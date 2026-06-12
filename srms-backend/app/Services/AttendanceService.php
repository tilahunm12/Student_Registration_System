<?php

namespace App\Services;

use App\Events\AttendanceMarked;
use App\Models\ActivityLog;
use App\Models\Attendance;
use App\Models\AttendanceQrSession;
use App\Models\CourseOffering;
use App\Models\Registration;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class AttendanceService
{
    public const ATTENDED_STATUSES = ['present', 'late', 'excused'];
    public const WARNING_THRESHOLD = 75.0;

    public function __construct(
        private NotificationService $notifications,
    ) {}

    public function generateQrSession(CourseOffering $courseOffering, User $instructor, int $ttlSeconds = 60, ?string $ip = null, ?string $userAgent = null): array
    {
        $ttlSeconds = max(30, min($ttlSeconds, 300));
        $plainToken = Str::random(48);

        $session = AttendanceQrSession::create([
            'course_offering_id' => $courseOffering->id,
            'generated_by' => $instructor->id,
            'attendance_date' => now()->toDateString(),
            'token_hash' => hash('sha256', $plainToken),
            'expires_at' => now()->addSeconds($ttlSeconds),
            'is_active' => true,
            'ip_address' => $ip,
            'user_agent' => $userAgent,
        ]);

        $token = $this->signToken($session->id, $plainToken);

        return [
            'session' => $session->load('courseOffering.course', 'generatedBy'),
            'token' => $token,
            'qr_svg' => QrCode::format('svg')->size(220)->generate($token),
            'expires_in_seconds' => $ttlSeconds,
        ];
    }

    public function scanQr(string $token, User $studentUser, ?string $ip = null, ?string $deviceInfo = null): Attendance
    {
        $session = $this->resolveQrSession($token);

        if (! $session || ! $session->is_active) {
            throw new \RuntimeException('Invalid attendance QR token.');
        }

        if ($session->isExpired()) {
            $session->update(['is_active' => false]);
            throw new \RuntimeException('Attendance QR token has expired.');
        }

        $student = Student::where('user_id', $studentUser->id)->first();
        if (! $student) {
            throw new \RuntimeException('Student profile not found.');
        }

        $registration = Registration::where('student_id', $student->id)
            ->where('course_offering_id', $session->course_offering_id)
            ->where('status', 'approved')
            ->where('approval_status', 'approved')
            ->first();

        if (! $registration) {
            throw new \RuntimeException('You are not registered for this course offering.');
        }

        return DB::transaction(function () use ($registration, $session, $studentUser, $ip, $deviceInfo) {
            $attendance = $this->markAttendance(
                registration: $registration,
                courseOffering: $session->courseOffering,
                status: 'present',
                method: 'qr_code',
                recordedBy: $studentUser,
                attendanceDate: $session->attendance_date->toDateString(),
                remarks: 'Marked by QR scan.',
                qrSession: $session,
                ip: $ip,
                deviceInfo: $deviceInfo,
            );

            $this->notifications->create(
                $studentUser->id,
                'Attendance Marked',
                "Attendance marked for {$session->courseOffering->course->code}.",
                'attendance',
                ['attendance_id' => $attendance->id, 'course_offering_id' => $session->course_offering_id],
                '/student/attendance'
            );

            return $attendance;
        });
    }

    public function markAttendance(Registration $registration, CourseOffering $courseOffering, string $status, string $method, ?User $recordedBy, ?string $attendanceDate = null, ?string $remarks = null, ?AttendanceQrSession $qrSession = null, ?string $ip = null, ?string $deviceInfo = null): Attendance
    {
        $attendanceDate ??= now()->toDateString();

        $existing = Attendance::where('registration_id', $registration->id)
            ->whereDate('attendance_date', $attendanceDate)
            ->first();

        if ($existing && $method === 'qr_code') {
            throw new \RuntimeException('Attendance already marked for this class date.');
        }

        $attendance = Attendance::updateOrCreate(
            [
                'registration_id' => $registration->id,
                'attendance_date' => $attendanceDate,
            ],
            [
                'course_offering_id' => $courseOffering->id,
                'check_in_time' => in_array($status, self::ATTENDED_STATUSES, true) ? now()->format('H:i:s') : null,
                'status' => $status,
                'attendance_method' => $method,
                'attendance_qr_session_id' => $qrSession?->id,
                'recorded_by' => $recordedBy?->id,
                'remarks' => $remarks,
                'ip_address' => $ip,
                'device_info' => $deviceInfo,
            ]
        );

        $attendance->load('registration.student.user', 'courseOffering.course', 'recordedBy');
        AttendanceMarked::dispatch($attendance);
        $this->sendWarningIfNeeded($attendance->registration->student, $courseOffering);

        return $attendance;
    }

    public function attendanceSummaryForStudent(Student $student, ?int $courseOfferingId = null): array
    {
        $query = Attendance::whereHas('registration', fn ($q) => $q->where('student_id', $student->id));

        if ($courseOfferingId) {
            $query->where('course_offering_id', $courseOfferingId);
        }

        return $this->summarizeAttendance($query->get());
    }

    public function courseAttendanceSummary(CourseOffering $courseOffering): array
    {
        $records = Attendance::with('registration.student.user')
            ->where('course_offering_id', $courseOffering->id)
            ->get();

        return [
            'course_offering_id' => $courseOffering->id,
            'course_code' => $courseOffering->course?->code,
            'course_title' => $courseOffering->course?->title,
            'summary' => $this->summarizeAttendance($records),
            'students' => $records
                ->groupBy('registration.student_id')
                ->map(function (Collection $studentRecords) {
                    $first = $studentRecords->first();
                    return [
                        'student_id' => $first->registration?->student?->student_id,
                        'name' => $first->registration?->student?->user?->full_name,
                        'summary' => $this->summarizeAttendance($studentRecords),
                    ];
                })
                ->values(),
        ];
    }

    public function analytics(?int $departmentId = null): array
    {
        $recordsQuery = Attendance::with([
            'registration.student.user',
            'registration.student.program.department',
            'courseOffering.course',
            'courseOffering.semester',
        ]);

        if ($departmentId) {
            $recordsQuery->whereHas('registration.student.program', fn ($q) => $q->where('department_id', $departmentId));
        }

        $records = $recordsQuery->get();

        return [
            'overall' => $this->summarizeAttendance($records),
            'top_attendance_students' => $this->rankStudents($records)->take(10)->values(),
            'low_attendance_students' => $this->rankStudents($records)
                ->filter(fn ($row) => $row['percentage'] < self::WARNING_THRESHOLD)
                ->values(),
            'trend' => $records
                ->groupBy(fn (Attendance $attendance) => $attendance->attendance_date?->toDateString())
                ->map(fn (Collection $dayRecords, string $date) => [
                    'date' => $date,
                    'percentage' => $this->summarizeAttendance($dayRecords)['percentage'],
                    'total' => $dayRecords->count(),
                ])
                ->sortBy('date')
                ->values(),
            'department_comparison' => $records
                ->groupBy(fn (Attendance $attendance) => $attendance->registration?->student?->program?->department?->name ?? 'Unassigned')
                ->map(fn (Collection $departmentRecords, string $department) => [
                    'department' => $department,
                    'summary' => $this->summarizeAttendance($departmentRecords),
                ])
                ->values(),
        ];
    }

    public function logActivity(?User $user, string $action, string $module, string $description, ?array $newValues = null): void
    {
        ActivityLog::create([
            'user_id' => $user?->id,
            'action' => $action,
            'module' => $module,
            'description' => $description,
            'new_values' => $newValues,
            'ip_address' => request()?->ip(),
            'user_agent' => request()?->userAgent(),
            'request_method' => request()?->method(),
            'url' => request()?->fullUrl(),
            'status' => 'success',
        ]);
    }

    private function resolveQrSession(string $token): ?AttendanceQrSession
    {
        $decoded = json_decode(base64_decode($token, true) ?: '', true);

        if (! is_array($decoded) || empty($decoded['sid']) || empty($decoded['nonce']) || empty($decoded['sig'])) {
            return null;
        }

        $expectedSignature = hash_hmac('sha256', "{$decoded['sid']}|{$decoded['nonce']}", config('app.key'));
        if (! hash_equals($expectedSignature, $decoded['sig'])) {
            return null;
        }

        return AttendanceQrSession::with('courseOffering.course')
            ->where('id', $decoded['sid'])
            ->where('token_hash', hash('sha256', $decoded['nonce']))
            ->first();
    }

    private function signToken(int $sessionId, string $nonce): string
    {
        $payload = [
            'sid' => $sessionId,
            'nonce' => $nonce,
            'sig' => hash_hmac('sha256', "{$sessionId}|{$nonce}", config('app.key')),
        ];

        return base64_encode(json_encode($payload));
    }

    private function summarizeAttendance(Collection|EloquentCollection $records): array
    {
        $total = $records->count();
        $attended = $records->whereIn('status', self::ATTENDED_STATUSES)->count();

        return [
            'total_sessions' => $total,
            'attended_sessions' => $attended,
            'present' => $records->where('status', 'present')->count(),
            'late' => $records->where('status', 'late')->count(),
            'absent' => $records->where('status', 'absent')->count(),
            'excused' => $records->where('status', 'excused')->count(),
            'percentage' => $total > 0 ? round(($attended / $total) * 100, 2) : 0.0,
        ];
    }

    private function rankStudents(Collection|EloquentCollection $records): Collection
    {
        return $records
            ->groupBy('registration.student_id')
            ->map(function (Collection $studentRecords) {
                $first = $studentRecords->first();
                $summary = $this->summarizeAttendance($studentRecords);

                return [
                    'student_id' => $first->registration?->student?->student_id,
                    'name' => $first->registration?->student?->user?->full_name,
                    'department' => $first->registration?->student?->program?->department?->name,
                    'percentage' => $summary['percentage'],
                    'summary' => $summary,
                ];
            })
            ->sortByDesc('percentage')
            ->values();
    }

    private function sendWarningIfNeeded(Student $student, CourseOffering $courseOffering): void
    {
        $summary = $this->attendanceSummaryForStudent($student, $courseOffering->id);

        if ($summary['total_sessions'] < 3 || $summary['percentage'] >= self::WARNING_THRESHOLD) {
            return;
        }

        $this->notifications->create(
            $student->user_id,
            'Attendance Warning',
            "Your attendance in {$courseOffering->course->code} is {$summary['percentage']}%, below the 75% requirement.",
            'attendance',
            [
                'course_offering_id' => $courseOffering->id,
                'percentage' => $summary['percentage'],
            ],
            '/student/attendance'
        );
    }
}
