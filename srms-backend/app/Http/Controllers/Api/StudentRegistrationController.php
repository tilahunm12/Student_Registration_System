<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ApproveStudentRegistrationRequest;
use App\Http\Requests\RejectStudentRegistrationRequest;
use App\Http\Requests\StoreStudentRegistrationRequest;
use App\Http\Resources\StudentRegistrationResource;
use App\Models\ActivityLog;
use App\Models\Department;
use App\Models\Program;
use App\Models\Role;
use App\Models\Student;
use App\Models\StudentRegistration;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StudentRegistrationController extends Controller
{
    public function store(StoreStudentRegistrationRequest $request): JsonResponse
    {
        $validated = $request->validated();

        DB::beginTransaction();

        try {
            $photoPath = $request->file('profile_photo')
                ->store('students', 'public');

            $registration = StudentRegistration::create([
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'gender' => $validated['gender'],
                'date_of_birth' => $validated['date_of_birth'],
                'department_id' => $validated['department_id'],
                'program_id' => $validated['program_id'],
                'profile_photo' => $photoPath,
                'password' => Hash::make($validated['password']),
                'status' => 'pending',
            ]);

            $this->logActivity($request, 'student_registration_submitted', 'registration', "Student registration request submitted for {$registration->email}.", null, $registration->toArray(), 'success');

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Student registration request created successfully.',
                'data' => new StudentRegistrationResource($registration->load(['department', 'program'])),
            ], 201);
        } catch (QueryException $exception) {
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => 'Unable to submit registration request at this time.',
                'error' => $exception->getMessage(),
            ], 500);
        }
    }

    public function pending(Request $request)
    {
        $query = StudentRegistration::with(['department', 'program'])
            ->where('status', 'pending');

        if ($request->filled('q')) {
            $search = trim($request->input('q'));
            $query->where(function ($query) use ($search) {
                $query->where('first_name', 'like', "%{$search}%")
                      ->orWhere('last_name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->input('department_id'));
        }

        if ($request->filled('program_id')) {
            $query->where('program_id', $request->input('program_id'));
        }

        $perPage = (int) $request->input('per_page', 15);
        $pending = $query->orderBy('created_at', 'desc')->paginate($perPage);

        return StudentRegistrationResource::collection($pending);
    }

    public function approve(ApproveStudentRegistrationRequest $request, StudentRegistration $registration): JsonResponse
    {
        if ($registration->status !== 'pending') {
            return response()->json([
                'status' => 'error',
                'message' => 'Only pending registrations may be approved.',
            ], 422);
        }

        DB::beginTransaction();

        try {
            $studentUser = User::where('email', $registration->email)->first();

            if (! $studentUser) {
                $studentRole = Role::where('name', 'student')->firstOrFail();

                $studentUser = User::create([
                    'first_name' => $registration->first_name,
                    'last_name' => $registration->last_name,
                    'email' => $registration->email,
                    'phone' => $registration->phone,
                    'password' => $registration->password,
                    'role_id' => $studentRole->id,
                    'is_active' => true,
                ]);
            }

            $student = Student::create([
                'user_id' => $studentUser->id,
                'program_id' => $registration->program_id,
                'student_id' => $this->generateStudentId(),
                'enrollment_year' => now()->year,
                'current_year' => 1,
                'semester_number' => 1,
                'gender' => $registration->gender,
                'date_of_birth' => $registration->date_of_birth,
                'status' => 'active',
                'admission_type' => 'regular',
            ]);

            $registration->update([
                'status' => 'approved',
                'student_id' => $student->student_id,
                'approved_by' => $request->user()->id,
                'approved_at' => now(),
            ]);

            app(NotificationService::class)->create(
                $studentUser->id,
                'Registration Approved',
                "Your student registration has been approved. Your student number is {$student->student_id}.",
                'registration',
                [
                    'student_id' => $student->student_id,
                    'registration_id' => $registration->id,
                ],
                '/dashboard/student'
            );

            $this->logActivity(
                $request,
                'student_registration_approved',
                'registration',
                "Student registration ID {$registration->id} approved by {$request->user()->email}.",
                $registration->getOriginal(),
                $registration->fresh()->toArray(),
                'success'
            );

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Student registration approved successfully.',
                'data' => new StudentRegistrationResource($registration->fresh()->load(['department', 'program', 'approvedBy'])),
            ], 200);
        } catch (ModelNotFoundException|QueryException $exception) {
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => 'Unable to approve registration at this time.',
                'error' => $exception->getMessage(),
            ], 500);
        }
    }

    public function reject(RejectStudentRegistrationRequest $request, StudentRegistration $registration): JsonResponse
    {
        if ($registration->status !== 'pending') {
            return response()->json([
                'status' => 'error',
                'message' => 'Only pending registrations may be rejected.',
            ], 422);
        }

        DB::beginTransaction();

        try {
            $oldValues = $registration->toArray();

            $registration->update([
                'status' => 'rejected',
                'rejection_reason' => $request->validated()['rejection_reason'],
                'approved_by' => $request->user()->id,
                'approved_at' => now(),
            ]);

            $studentUser = User::where('email', $registration->email)->first();
            if ($studentUser) {
                app(NotificationService::class)->create(
                    $studentUser->id,
                    'Registration Rejected',
                    "Your student registration was rejected. Reason: {$request->validated()['rejection_reason']}",
                    'registration',
                    ['registration_id' => $registration->id],
                    '/login'
                );
            }

            $this->logActivity(
                $request,
                'student_registration_rejected',
                'registration',
                "Student registration ID {$registration->id} rejected by {$request->user()->email}.",
                $oldValues,
                $registration->fresh()->toArray(),
                'warning'
            );

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Registration has been rejected.',
                'data' => new StudentRegistrationResource($registration->fresh()->load(['department', 'program', 'approvedBy'])),
            ], 200);
        } catch (QueryException $exception) {
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => 'Unable to reject registration at this time.',
                'error' => $exception->getMessage(),
            ], 500);
        }
    }

    private function generateStudentId(): string
    {
        $year = now()->year;
        $count = Student::where('enrollment_year', $year)->count() + 1;

        return sprintf('UOG/%s/%03d', $year, $count);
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
