<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use App\Services\NotificationService;
use App\Services\QRVerificationService;
use App\Services\StudentIDService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StudentIDController extends Controller
{
    public function __construct(
        private StudentIDService $studentIDService,
        private QRVerificationService $verificationService,
    ) {}

    public function downloadStudentID(Request $request): JsonResponse|StreamedResponse
    {
        $actor = $request->user()->load('role');
        $actorRole = $actor->role?->name;

        if (! in_array($actorRole, ['student', 'registrar', 'admin'], true)) {
            return $this->error('You are not authorized to generate student ID cards.', 403);
        }

        $studentUserId = (int) $request->query('student_id', $actor->id);

        if ($actorRole === 'student' && $studentUserId !== $actor->id) {
            return $this->error('Students can only generate their own ID card.', 403);
        }

        if ($actorRole !== 'student' && ! $request->filled('student_id')) {
            return $this->error('student_id is required for registrar/admin ID generation.', 422);
        }

        $student = User::with('student.program.department')->find($studentUserId);

        if (! $student || ! $student->student) {
            return $this->error('Student profile not found.', 404);
        }

        $verification = $this->verificationService->generateVerificationToken($student, 'student_id');
        $pdfPath = $this->studentIDService->generateStudentID($student, $verification);
        $verification->update(['pdf_path' => $pdfPath]);

        $this->notify($student->id, 'Digital Student ID Generated', 'Your digital student ID PDF was generated.', Storage::disk('public')->url($pdfPath));
        $this->logActivity($request, 'student_id_generated', 'student_id', "Digital student ID generated for user ID {$student->id}.", [
            'student_user_id' => $student->id,
            'verification_id' => $verification->id,
            'pdf_path' => $pdfPath,
        ]);

        if ($request->boolean('download')) {
            return Storage::disk('public')->download($pdfPath);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Digital student ID card generated successfully.',
            'data' => [
                'student_id' => $student->student->student_id,
                'pdf_path' => $pdfPath,
                'pdf_url' => Storage::disk('public')->url($pdfPath),
                'verification_token' => $verification->verification_token,
                'verify_url' => $this->verificationService->publicVerifyUrl($verification),
                'expires_at' => $verification->expires_at,
            ],
        ]);
    }

    private function error(string $message, int $status): JsonResponse
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
        ], $status);
    }

    private function notify(int $userId, string $title, string $message, ?string $actionUrl = null): void
    {
        app(NotificationService::class)->create($userId, $title, $message, 'success', null, $actionUrl, now()->addMonth());
    }

    private function logActivity(Request $request, string $action, string $module, string $description, ?array $newValues = null): void
    {
        ActivityLog::create([
            'user_id' => $request->user()?->id,
            'action' => $action,
            'module' => $module,
            'description' => $description,
            'new_values' => $newValues,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'request_method' => $request->method(),
            'url' => $request->fullUrl(),
            'status' => 'success',
        ]);
    }
}
