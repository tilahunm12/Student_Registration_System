<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\RejectGradeRequest;
use App\Http\Requests\StoreGradeRequest;
use App\Http\Requests\UpdateGradeRequest;
use App\Http\Resources\GradeResource;
use App\Http\Resources\RegistrationResource;
use App\Models\ActivityLog;
use App\Models\CourseOffering;
use App\Models\Grade;
use App\Models\Registration;
use App\Models\Semester;
use App\Models\Student;
use App\Services\GPAService;
use App\Services\GradeCalculationService;
use App\Services\NotificationService;
use App\Services\TranscriptPDFService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GradeManagementController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:instructor')->only(['instructorCourseOfferingStudents', 'store', 'update', 'submit']);
        $this->middleware('role:admin,registrar')->only(['approve', 'reject', 'lock']);
        $this->middleware('role:student')->only(['studentResults', 'studentTranscript', 'studentGpa']);
    }

    public function instructorCourseOfferingStudents(Request $request, int $offeringId)
    {
        $user = $request->user();
        $instructor = $user->instructor;

        if (! $instructor) {
            return response()->json(['status' => 'error', 'message' => 'Instructor profile not found.'], 404);
        }

        $offering = CourseOffering::with(['course', 'registrations.student.user', 'registrations.grade'])
            ->where('id', $offeringId)
            ->where('instructor_id', $instructor->id)
            ->firstOrFail();

        return response()->json([
            'status' => 'success',
            'data' => RegistrationResource::collection($offering->registrations),
        ]);
    }

    public function store(StoreGradeRequest $request, GradeCalculationService $calculator): JsonResponse
    {
        $user = $request->user();
        $instructor = $user->instructor;

        if (! $instructor) {
            return response()->json(['status' => 'error', 'message' => 'Instructor profile not found.'], 404);
        }

        $registration = Registration::with('courseOffering')->findOrFail($request->input('registration_id'));

        if ($registration->courseOffering->instructor_id !== $instructor->id) {
            return response()->json(['status' => 'error', 'message' => 'You are not authorized to grade this registration.'], 403);
        }

        if (Grade::where('registration_id', $registration->id)->exists()) {
            return response()->json(['status' => 'error', 'message' => 'Grade already exists for this registration.'], 422);
        }

        $gradeData = $calculator->calculate($request->only(['assignment', 'quiz', 'mid_exam', 'final_exam']));

        DB::beginTransaction();

        try {
            $grade = Grade::create(array_merge($gradeData, [
                'registration_id' => $registration->id,
                'instructor_id' => $instructor->id,
                'remarks' => $request->input('remarks'),
                'status' => 'draft',
            ]));

            $this->createNotification(
                $user->id,
                'Grade Draft Created',
                "Grade draft created for {$registration->courseOffering->course->code} ({$registration->courseOffering->course->title}).",
                'grade'
            );

            $this->logActivity(
                $request,
                'grade_created',
                'grades',
                "Draft grade created for registration ID {$registration->id}.",
                null,
                $grade->toArray(),
                'success'
            );

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Grade draft created successfully.',
                'data' => new GradeResource($grade->load('registration.courseOffering.course', 'instructor.user')),
            ], 201);
        } catch (QueryException $exception) {
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create grade.',
                'error' => $exception->getMessage(),
            ], 500);
        }
    }

    public function update(UpdateGradeRequest $request, Grade $grade, GradeCalculationService $calculator): JsonResponse
    {
        if ($grade->status === 'locked') {
            return response()->json(['status' => 'error', 'message' => 'Locked grades cannot be modified.'], 422);
        }

        $user = $request->user();
        $instructor = $user->instructor;

        if (! $instructor || $grade->instructor_id !== $instructor->id) {
            return response()->json(['status' => 'error', 'message' => 'You are not authorized to update this grade.'], 403);
        }

        $existingData = $grade->toArray();
        $updates = $request->only(['assignment', 'quiz', 'mid_exam', 'final_exam', 'remarks']);

        if (count(array_filter($updates)) === 0) {
            return response()->json(['status' => 'error', 'message' => 'No grade fields provided.'], 422);
        }

        $gradeData = $calculator->calculate(array_merge($grade->toArray(), $updates));
        $newStatus = $grade->status === 'submitted' ? 'draft' : $grade->status;

        $grade->update(array_merge($gradeData, $updates, [
            'status' => $newStatus,
            'submitted_at' => $newStatus === 'draft' ? null : $grade->submitted_at,
        ]));

        $this->createNotification(
            $user->id,
            'Grade Updated',
            "Grade updated for registration ID {$grade->registration_id}.",
            'grade'
        );

        $this->logActivity(
            $request,
            'grade_updated',
            'grades',
            "Grade updated for grade ID {$grade->id}.",
            $existingData,
            $grade->toArray(),
            'success'
        );

        $this->regenerateActiveTranscripts($grade);

        return response()->json([
            'status' => 'success',
            'message' => 'Grade updated successfully.',
            'data' => new GradeResource($grade->load('registration.courseOffering.course', 'instructor.user')),
        ]);
    }

    public function submit(Request $request, Grade $grade): JsonResponse
    {
        if ($grade->status !== 'draft') {
            return response()->json(['status' => 'error', 'message' => 'Only draft grades can be submitted.'], 422);
        }

        $user = $request->user();
        $instructor = $user->instructor;

        if (! $instructor || $grade->instructor_id !== $instructor->id) {
            return response()->json(['status' => 'error', 'message' => 'You are not authorized to submit this grade.'], 403);
        }

        $grade->update([
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        $this->createNotification(
            $user->id,
            'Grade Submitted',
            "Grade submitted for registration ID {$grade->registration_id}.",
            'grade'
        );

        $this->logActivity(
            $request,
            'grade_submitted',
            'grades',
            "Grade submitted for grade ID {$grade->id}.",
            null,
            $grade->toArray(),
            'success'
        );

        return response()->json([
            'status' => 'success',
            'message' => 'Grade submitted for approval.',
            'data' => new GradeResource($grade->load('registration.courseOffering.course', 'instructor.user')),
        ]);
    }

    public function approve(Request $request, Grade $grade): JsonResponse
    {
        if ($grade->status !== 'submitted') {
            return response()->json(['status' => 'error', 'message' => 'Only submitted grades can be approved.'], 422);
        }

        $user = $request->user();
        $status = $user->role->name === 'registrar' ? 'registrar_approved' : 'department_approved';
        $updateData = [
            'status' => $status,
            'published_at' => now(),
        ];

        if ($status === 'registrar_approved') {
            $updateData['approved_by_registrar'] = $user->id;
            $updateData['registrar_approved_at'] = now();
        } else {
            $updateData['approved_by_department'] = $user->id;
            $updateData['department_approved_at'] = now();
        }

        $grade->update($updateData);

        $notificationUserId = optional($grade->registration->student->user)->id;
        if ($notificationUserId) {
            $this->createNotification(
                $notificationUserId,
                'Grade Approved',
                "Grade for {$grade->registration->courseOffering->course->code} has been approved.",
                'grade'
            );
        }

        $this->logActivity(
            $request,
            'grade_approved',
            'grades',
            "Grade ID {$grade->id} approved by {$user->role->name}.",
            null,
            $grade->toArray(),
            'success'
        );

        $this->regenerateActiveTranscripts($grade);

        return response()->json([
            'status' => 'success',
            'message' => 'Grade approved successfully.',
            'data' => new GradeResource($grade->load('registration.courseOffering.course', 'instructor.user')),
        ]);
    }

    public function reject(RejectGradeRequest $request, Grade $grade): JsonResponse
    {
        if ($grade->status !== 'submitted') {
            return response()->json(['status' => 'error', 'message' => 'Only submitted grades can be rejected.'], 422);
        }

        $grade->update([
            'status' => 'draft',
            'rejection_reason' => $request->input('reason'),
            'submitted_at' => null,
        ]);

        $this->createNotification(
            $grade->instructor->user->id,
            'Grade Rejected',
            "Grade for registration ID {$grade->registration_id} was rejected. Reason: {$request->input('reason')}",
            'grade'
        );

        $this->logActivity(
            $request,
            'grade_rejected',
            'grades',
            "Grade ID {$grade->id} rejected.",
            null,
            $grade->toArray(),
            'warning'
        );

        $this->regenerateActiveTranscripts($grade);

        return response()->json([
            'status' => 'success',
            'message' => 'Grade rejected and returned to draft status.',
            'data' => new GradeResource($grade->fresh()->load('registration.courseOffering.course', 'instructor.user')),
        ]);
    }

    public function lock(Request $request, Grade $grade): JsonResponse
    {
        if (! in_array($grade->status, ['department_approved', 'registrar_approved', 'published'], true)) {
            return response()->json(['status' => 'error', 'message' => 'Only approved grades can be locked.'], 422);
        }

        $grade->update([
            'status' => 'locked',
            'locked_at' => now(),
        ]);

        $this->createNotification(
            optional($grade->registration->student->user)->id,
            'Grade Locked',
            "Grade for {$grade->registration->courseOffering->course->code} has been locked.",
            'grade'
        );

        $this->logActivity(
            $request,
            'grade_locked',
            'grades',
            "Grade ID {$grade->id} locked.",
            null,
            $grade->toArray(),
            'success'
        );

        $this->regenerateActiveTranscripts($grade);

        return response()->json([
            'status' => 'success',
            'message' => 'Grade locked successfully.',
            'data' => new GradeResource($grade->load('registration.courseOffering.course', 'instructor.user')),
        ]);
    }

    public function studentResults(Request $request): JsonResponse
    {
        $user = $request->user();
        $student = Student::where('user_id', $user->id)->firstOrFail();

        $currentSemester = Semester::current();
        if (! $currentSemester) {
            return response()->json(['status' => 'error', 'message' => 'No active semester found.'], 404);
        }

        $registrations = Registration::with(['courseOffering.course', 'courseOffering.instructor.user', 'grade'])
            ->where('student_id', $student->id)
            ->where('semester_id', $currentSemester->id)
            ->where('status', 'approved')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => RegistrationResource::collection($registrations),
        ]);
    }

    public function studentTranscript(Request $request, GPAService $gpaService): JsonResponse
    {
        $user = $request->user();
        $student = Student::where('user_id', $user->id)->firstOrFail();

        $registrations = Registration::with(['semester', 'courseOffering.course', 'courseOffering.instructor.user', 'grade'])
            ->where('student_id', $student->id)
            ->where('status', 'approved')
            ->whereHas('grade', fn ($query) => $query->whereIn('status', ['published', 'locked']))
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => [
                'transcript' => $gpaService->buildTranscript($registrations),
                'cumulative_gpa' => $gpaService->calculateGpa($registrations),
            ],
        ]);
    }

    public function studentGpa(Request $request, GPAService $gpaService): JsonResponse
    {
        $user = $request->user();
        $student = Student::where('user_id', $user->id)->firstOrFail();
        $currentSemester = Semester::current();

        if (! $currentSemester) {
            return response()->json(['status' => 'error', 'message' => 'No active semester found.'], 404);
        }

        $semesterRegistrations = Registration::with(['courseOffering.course', 'grade'])
            ->where('student_id', $student->id)
            ->where('semester_id', $currentSemester->id)
            ->where('status', 'approved')
            ->whereHas('grade', fn ($query) => $query->whereIn('status', ['published', 'locked']))
            ->get();

        $allRegistrations = Registration::with(['courseOffering.course', 'grade'])
            ->where('student_id', $student->id)
            ->where('status', 'approved')
            ->whereHas('grade', fn ($query) => $query->whereIn('status', ['published', 'locked']))
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => [
                'current_semester' => [
                    'semester_id' => $currentSemester->id,
                    'semester_name' => $currentSemester->name,
                    'gpa' => $gpaService->calculateGpa($semesterRegistrations),
                ],
                'cumulative' => $gpaService->calculateGpa($allRegistrations),
            ],
        ]);
    }

    private function createNotification(?int $userId, string $title, string $message, string $type): void
    {
        if (! $userId) {
            return;
        }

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

    private function regenerateActiveTranscripts(Grade $grade): void
    {
        $studentUser = $grade->loadMissing('registration.student.user')->registration?->student?->user;

        if (! $studentUser) {
            return;
        }

        app(TranscriptPDFService::class)->regenerateActiveTranscriptsForStudent($studentUser);
    }
}
