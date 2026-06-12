<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\DropCourseRequest;
use App\Http\Requests\RegisterCourseRequest;
use App\Http\Resources\CourseOfferingResource;
use App\Http\Resources\RegistrationResource;
use App\Models\ActivityLog;
use App\Models\CourseOffering;
use App\Models\Registration;
use App\Models\Semester;
use App\Models\Student;
use App\Services\NotificationService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CourseRegistrationController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:student')->only(['register', 'drop', 'myCourses', 'myTimetable']);
    }

    public function currentOfferings(Request $request)
    {
        $semester = Semester::current();

        if (! $semester) {
            return response()->json([
                'status' => 'error',
                'message' => 'No active semester found.',
            ], 404);
        }

        $query = CourseOffering::with(['course', 'instructor.user'])
            ->where('semester_id', $semester->id)
            ->where('status', 'open')
            ->where('registration_open', true);

        if ($request->filled('q')) {
            $search = trim($request->input('q'));
            $query->whereHas('course', function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('title', 'like', "%{$search}%");
            });
        }

        if ($request->filled('delivery_mode')) {
            $query->where('delivery_mode', $request->input('delivery_mode'));
        }

        $perPage = (int) $request->input('per_page', 20);
        $offerings = $query->orderBy('id')->paginate($perPage);

        return CourseOfferingResource::collection($offerings);
    }

    public function register(RegisterCourseRequest $request): JsonResponse
    {
        $user = $request->user();
        $student = Student::where('user_id', $user->id)->firstOrFail();
        $courseOffering = CourseOffering::with('course', 'semester')->findOrFail($request->input('course_offering_id'));

        // Validation checks
        $validation = $this->validateRegistration($student, $courseOffering);

        if (! $validation['valid']) {
            return response()->json([
                'status' => 'error',
                'message' => $validation['message'],
            ], 422);
        }

        DB::beginTransaction();

        try {
            // Create registration
            $registration = Registration::create([
                'student_id' => $student->id,
                'course_offering_id' => $courseOffering->id,
                'semester_id' => $courseOffering->semester_id,
                'registration_date' => now()->toDateString(),
                'status' => 'pending',
                'approval_status' => 'pending',
            ]);

            // Auto-approve (registrar workflow simplified for this demo)
            $registration->update([
                'approval_status' => 'approved',
                'approved_by' => $user->id,
                'approved_at' => now(),
            ]);

            // Increment enrolled count
            $courseOffering->increment('enrolled_students');

            // Create notification
            $this->createNotification(
                $user->id,
                'Course Registration Successful',
                "You have successfully registered for {$courseOffering->course->code}: {$courseOffering->course->title}.",
                'registration'
            );

            // Log activity
            $this->logActivity(
                $request,
                'course_registration',
                'course_registration',
                "Student registered for course offering ID {$courseOffering->id}",
                null,
                $registration->toArray(),
                'success'
            );

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Successfully registered for course.',
                'data' => new RegistrationResource($registration->load('courseOffering.course', 'courseOffering.instructor')),
            ], 201);
        } catch (QueryException $exception) {
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => 'Unable to register for course at this time.',
                'error' => $exception->getMessage(),
            ], 500);
        }
    }

    public function drop(DropCourseRequest $request): JsonResponse
    {
        $user = $request->user();
        $registration = Registration::where('id', $request->input('registration_id'))
            ->whereHas('student', fn ($q) => $q->where('user_id', $user->id))
            ->firstOrFail();

        if ($registration->status === 'dropped') {
            return response()->json([
                'status' => 'error',
                'message' => 'Course already dropped.',
            ], 422);
        }

        $semester = $registration->semester;

        if (now()->toDate() > $semester->add_drop_deadline) {
            return response()->json([
                'status' => 'error',
                'message' => 'Add/Drop deadline has passed.',
            ], 422);
        }

        DB::beginTransaction();

        try {
            $courseOffering = $registration->courseOffering;

            // Update registration status
            $registration->update([
                'status' => 'dropped',
                'dropped_at' => now(),
            ]);

            // Decrement enrolled count
            $courseOffering->decrement('enrolled_students');

            // Create notification
            $this->createNotification(
                $user->id,
                'Course Dropped',
                "You have dropped {$courseOffering->course->code}: {$courseOffering->course->title}.",
                'registration'
            );

            // Log activity
            $this->logActivity(
                $request,
                'course_dropped',
                'course_registration',
                "Student dropped course offering ID {$courseOffering->id}",
                $registration->toArray(),
                $registration->fresh()->toArray(),
                'success'
            );

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Course dropped successfully.',
                'data' => new RegistrationResource($registration->fresh()->load('courseOffering.course')),
            ], 200);
        } catch (QueryException $exception) {
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => 'Unable to drop course at this time.',
                'error' => $exception->getMessage(),
            ], 500);
        }
    }

    public function myCourses(Request $request)
    {
        $user = $request->user();
        $student = Student::where('user_id', $user->id)->firstOrFail();
        $semester = Semester::current();

        if (! $semester) {
            return response()->json([
                'status' => 'error',
                'message' => 'No active semester found.',
            ], 404);
        }

        $query = Registration::with(['courseOffering.course', 'courseOffering.instructor.user', 'courseOffering.semester'])
            ->where('student_id', $student->id)
            ->where('semester_id', $semester->id)
            ->whereIn('status', ['pending', 'approved']);

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $perPage = (int) $request->input('per_page', 20);
        $courses = $query->orderBy('created_at', 'desc')->paginate($perPage);

        return RegistrationResource::collection($courses);
    }

    public function myTimetable(Request $request)
    {
        $user = $request->user();
        $student = Student::where('user_id', $user->id)->firstOrFail();
        $semester = Semester::current();

        if (! $semester) {
            return response()->json([
                'status' => 'error',
                'message' => 'No active semester found.',
            ], 404);
        }

        $registrations = Registration::with(['courseOffering.course', 'courseOffering.instructor.user'])
            ->where('student_id', $student->id)
            ->where('semester_id', $semester->id)
            ->where('status', 'approved')
            ->get();

        $timetable = [];

        foreach ($registrations as $registration) {
            $offering = $registration->courseOffering;

            if (! $offering->class_days || ! $offering->start_time) {
                continue;
            }

            $days = explode(',', $offering->class_days);

            foreach ($days as $day) {
                $timetable[] = [
                    'course_code' => $offering->course->code,
                    'course_title' => $offering->course->title,
                    'instructor' => $offering->instructor?->user->full_name,
                    'day' => trim($day),
                    'start_time' => $offering->start_time->format('H:i'),
                    'end_time' => $offering->end_time->format('H:i'),
                    'room' => $offering->room,
                    'delivery_mode' => $offering->delivery_mode,
                ];
            }
        }

        return response()->json([
            'status' => 'success',
            'data' => $timetable,
        ], 200);
    }

    private function validateRegistration(Student $student, CourseOffering $courseOffering): array
    {
        $semester = $courseOffering->semester;

        // Check if registration window is open
        if (now()->toDate() < $semester->registration_start) {
            return [
                'valid' => false,
                'message' => 'Registration has not yet opened for this semester.',
            ];
        }

        if (now()->toDate() > $semester->registration_end) {
            return [
                'valid' => false,
                'message' => 'Registration period has ended.',
            ];
        }

        // Check if course is open for registration
        if (! $courseOffering->registration_open || $courseOffering->status !== 'open') {
            return [
                'valid' => false,
                'message' => 'This course is not open for registration.',
            ];
        }

        // Check capacity
        if ($courseOffering->isFull()) {
            $this->createNotification(
                $student->user_id,
                'Class Full',
                "{$courseOffering->course->code} is now full and has no available spots.",
                'registration'
            );

            return [
                'valid' => false,
                'message' => 'This course is full.',
            ];
        }

        // Check duplicate registration
        if ($this->isAlreadyRegistered($student, $courseOffering)) {
            return [
                'valid' => false,
                'message' => 'You are already registered for this course.',
            ];
        }

        // Check prerequisites
        $prerequisiteCheck = $this->checkPrerequisites($student, $courseOffering->course);

        if (! $prerequisiteCheck['valid']) {
            return $prerequisiteCheck;
        }

        // Check credit hour limit
        $creditCheck = $this->checkCreditHourLimit($student, $courseOffering);

        if (! $creditCheck['valid']) {
            return $creditCheck;
        }

        // Check timetable conflicts
        $conflictCheck = $this->checkTimetableConflict($student, $courseOffering);

        if (! $conflictCheck['valid']) {
            return $conflictCheck;
        }

        return ['valid' => true];
    }

    private function isAlreadyRegistered(Student $student, CourseOffering $courseOffering): bool
    {
        return Registration::where('student_id', $student->id)
            ->where('course_offering_id', $courseOffering->id)
            ->whereIn('status', ['pending', 'approved'])
            ->exists();
    }

    private function checkPrerequisites(Student $student, $course): array
    {
        $prerequisites = $course->prerequisites;

        if ($prerequisites->isEmpty()) {
            return ['valid' => true];
        }

        foreach ($prerequisites as $prerequisite) {
            $registration = Registration::whereHas('courseOffering', fn ($q) => $q->where('course_id', $prerequisite->id))
                ->where('student_id', $student->id)
                ->where('status', 'approved')
                ->where('approval_status', 'approved')
                ->first();

            if (! $registration || ! $registration->final_grade) {
                return [
                    'valid' => false,
                    'message' => "You must complete {$prerequisite->code} before registering for {$course->code}.",
                ];
            }
        }

        return ['valid' => true];
    }

    private function checkCreditHourLimit(Student $student, CourseOffering $courseOffering): array
    {
        $semester = $courseOffering->semester;

        $currentCredits = Registration::whereHas('courseOffering', fn ($q) => $q->where('semester_id', $semester->id))
            ->where('student_id', $student->id)
            ->where('status', 'approved')
            ->whereHas('courseOffering.course', fn ($q) => $q->selectRaw('sum(credit_hours) as total'))
            ->get()
            ->sum(fn ($r) => $r->courseOffering->course->credit_hours);

        $newTotal = $currentCredits + $courseOffering->course->credit_hours;

        if ($newTotal > 21) {
            return [
                'valid' => false,
                'message' => "Registering for this course would exceed the 21 credit hour limit ({$newTotal} hours total).",
            ];
        }

        return ['valid' => true];
    }

    private function checkTimetableConflict(Student $student, CourseOffering $courseOffering): array
    {
        if (! $courseOffering->class_days || ! $courseOffering->start_time || ! $courseOffering->end_time) {
            return ['valid' => true];
        }

        $newDays = explode(',', $courseOffering->class_days);

        $existingRegistrations = Registration::whereHas('courseOffering', fn ($q) => $q->where('semester_id', $courseOffering->semester_id))
            ->where('student_id', $student->id)
            ->where('status', 'approved')
            ->with('courseOffering')
            ->get();

        foreach ($existingRegistrations as $registration) {
            $existing = $registration->courseOffering;

            if (! $existing->class_days || ! $existing->start_time || ! $existing->end_time) {
                continue;
            }

            $existingDays = explode(',', $existing->class_days);

            foreach ($newDays as $newDay) {
                if (! in_array(trim($newDay), array_map('trim', $existingDays))) {
                    continue;
                }

                if ($this->timesOverlap($courseOffering->start_time, $courseOffering->end_time, $existing->start_time, $existing->end_time)) {
                    return [
                        'valid' => false,
                        'message' => "Time conflict with {$existing->course->code} on {$newDay}.",
                    ];
                }
            }
        }

        return ['valid' => true];
    }

    private function timesOverlap($start1, $end1, $start2, $end2): bool
    {
        return $start1 < $end2 && $end1 > $start2;
    }

    private function createNotification(int $userId, string $title, string $message, string $type): void
    {
        app(NotificationService::class)->create($userId, $title, $message, $type);
    }

    private function logActivity(Request $request, string $action, string $module, string $description, $oldValues = null, $newValues = null, string $status = 'success'): void
    {
        ActivityLog::create([
            'user_id' => optional($request->user())->id,
            'action' => $action,
            'module' => $module,
            'description' => $description,
            'old_values' => $oldValues ? json_decode(json_encode($oldValues), true) : null,
            'new_values' => $newValues ? json_decode(json_encode($newValues), true) : null,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'request_method' => $request->method(),
            'url' => $request->fullUrl(),
            'status' => $status,
        ]);
    }
}
