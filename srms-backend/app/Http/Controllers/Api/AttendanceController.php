<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AttendanceResource;
use App\Models\Attendance;
use App\Models\CourseOffering;
use App\Models\Registration;
use App\Models\Student;
use App\Services\AttendanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AttendanceController extends Controller
{
    public function __construct(
        private AttendanceService $attendanceService,
    ) {}

    public function manual(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'course_offering_id' => ['required', 'exists:course_offerings,id'],
            'attendance_date' => ['nullable', 'date'],
            'records' => ['nullable', 'array', 'min:1'],
            'records.*.registration_id' => ['nullable', 'exists:registrations,id'],
            'records.*.student_id' => ['nullable', 'exists:students,id'],
            'records.*.status' => ['required_with:records', Rule::in(['present', 'absent', 'late', 'excused'])],
            'records.*.remarks' => ['nullable', 'string'],
            'registration_id' => ['nullable', 'required_without_all:records,student_id', 'exists:registrations,id'],
            'student_id' => ['nullable', 'required_without_all:records,registration_id', 'exists:students,id'],
            'status' => ['nullable', 'required_without:records', Rule::in(['present', 'absent', 'late', 'excused'])],
            'remarks' => ['nullable', 'string'],
        ]);

        $courseOffering = CourseOffering::with('course', 'instructor.user')->findOrFail($validated['course_offering_id']);
        if (! $this->canManageCourse($request, $courseOffering)) {
            return $this->error('You are not authorized to manage attendance for this course offering.', 403);
        }

        $rows = $validated['records'] ?? [[
            'registration_id' => $validated['registration_id'] ?? null,
            'student_id' => $validated['student_id'] ?? null,
            'status' => $validated['status'],
            'remarks' => $validated['remarks'] ?? null,
        ]];

        $records = DB::transaction(function () use ($rows, $courseOffering, $validated, $request) {
            return new EloquentCollection(collect($rows)->map(function (array $row) use ($courseOffering, $validated, $request) {
                $registration = $this->resolveRegistration($courseOffering->id, $row);

                return $this->attendanceService->markAttendance(
                    registration: $registration,
                    courseOffering: $courseOffering,
                    status: $row['status'],
                    method: 'manual',
                    recordedBy: $request->user(),
                    attendanceDate: $validated['attendance_date'] ?? now()->toDateString(),
                    remarks: $row['remarks'] ?? null,
                    ip: $request->ip(),
                    deviceInfo: $request->userAgent(),
                );
            })->all());
        });

        $this->attendanceService->logActivity($request->user(), 'attendance_manual_recorded', 'attendance', "Manual attendance recorded for course offering ID {$courseOffering->id}.", [
            'course_offering_id' => $courseOffering->id,
            'records' => $records->pluck('id')->all(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Attendance recorded successfully.',
            'data' => AttendanceResource::collection($records->load('registration.student.user', 'courseOffering.course', 'recordedBy')),
        ]);
    }

    public function student(Request $request): JsonResponse
    {
        $student = Student::where('user_id', $request->user()->id)->firstOrFail();
        $courseOfferingId = $request->filled('course_offering_id') ? (int) $request->input('course_offering_id') : null;

        $query = Attendance::with('registration.student.user', 'courseOffering.course', 'courseOffering.semester', 'recordedBy')
            ->whereHas('registration', fn ($q) => $q->where('student_id', $student->id));

        if ($courseOfferingId) {
            $query->where('course_offering_id', $courseOfferingId);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Student attendance retrieved successfully.',
            'summary' => $this->attendanceService->attendanceSummaryForStudent($student, $courseOfferingId),
            'data' => AttendanceResource::collection(
                $query->orderByDesc('attendance_date')->paginate((int) $request->input('per_page', 20))
            ),
        ]);
    }

    public function course(Request $request, int $id): JsonResponse
    {
        $courseOffering = CourseOffering::with('course', 'instructor.user')->findOrFail($id);
        if (! $this->canManageCourse($request, $courseOffering, allowRegistrar: true)) {
            return $this->error('You are not authorized to view attendance for this course offering.', 403);
        }

        $records = Attendance::with('registration.student.user', 'courseOffering.course', 'recordedBy')
            ->where('course_offering_id', $courseOffering->id)
            ->when($request->filled('date'), fn ($q) => $q->whereDate('attendance_date', $request->input('date')))
            ->orderByDesc('attendance_date')
            ->paginate((int) $request->input('per_page', 30));

        return response()->json([
            'status' => 'success',
            'message' => 'Course attendance retrieved successfully.',
            'analytics' => $this->attendanceService->courseAttendanceSummary($courseOffering),
            'data' => AttendanceResource::collection($records),
        ]);
    }

    private function resolveRegistration(int $courseOfferingId, array $row): Registration
    {
        $query = Registration::with('student.user')
            ->where('course_offering_id', $courseOfferingId)
            ->where('status', 'approved')
            ->where('approval_status', 'approved');

        if (! empty($row['registration_id'])) {
            return $query->where('id', $row['registration_id'])->firstOrFail();
        }

        return $query->where('student_id', $row['student_id'])->firstOrFail();
    }

    private function canManageCourse(Request $request, CourseOffering $courseOffering, bool $allowRegistrar = false): bool
    {
        $user = $request->user()->loadMissing('role', 'instructor');
        $role = $user->role?->name;

        if ($allowRegistrar && in_array($role, ['admin', 'registrar'], true)) {
            return true;
        }

        return $role === 'instructor' && $user->instructor?->id === $courseOffering->instructor_id;
    }

    private function error(string $message, int $status): JsonResponse
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
        ], $status);
    }
}
