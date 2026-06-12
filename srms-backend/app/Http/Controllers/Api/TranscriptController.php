<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\TranscriptVerification;
use App\Models\User;
use App\Services\NotificationService;
use App\Services\QRVerificationService;
use App\Services\TranscriptPDFService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TranscriptController extends Controller
{
    public function __construct(
        private TranscriptPDFService $transcriptService,
        private QRVerificationService $verificationService,
    ) {}

    public function downloadTranscriptPDF(Request $request): JsonResponse|StreamedResponse
    {
        $actor = $request->user()->load('role');
        $actorRole = $actor->role?->name;

        if (! in_array($actorRole, ['student', 'registrar', 'admin'], true)) {
            return $this->error('You are not authorized to generate transcripts.', 403);
        }

        $studentUserId = (int) $request->query('student_id', $actor->id);

        if ($actorRole === 'student' && $studentUserId !== $actor->id) {
            return $this->error('Students can only generate their own transcript.', 403);
        }

        if ($actorRole !== 'student' && ! $request->filled('student_id')) {
            return $this->error('student_id is required for registrar/admin transcript generation.', 422);
        }

        $student = User::with('student.program.department', 'role')->find($studentUserId);

        if (! $student || ! $student->student) {
            return $this->error('Student profile not found.', 404);
        }

        $verification = $this->verificationService->generateVerificationToken($student, 'transcript');
        $pdfPath = $this->transcriptService->generateTranscriptPDF($student, $verification);
        $verification->update(['pdf_path' => $pdfPath]);

        $this->notify($student->id, 'Official Transcript Generated', 'Your official transcript PDF was generated.', 'success', Storage::disk('public')->url($pdfPath));
        $this->logActivity($request, 'transcript_generated', 'transcripts', "Official transcript generated for user ID {$student->id}.", [
            'student_user_id' => $student->id,
            'verification_id' => $verification->id,
            'pdf_path' => $pdfPath,
        ]);

        if ($request->boolean('download')) {
            return Storage::disk('public')->download($pdfPath);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Official transcript PDF generated successfully.',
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

    public function getTranscriptHistory(Request $request): JsonResponse
    {
        $actor = $request->user()->load('role');
        $actorRole = $actor->role?->name;

        if (! in_array($actorRole, ['student', 'registrar', 'admin'], true)) {
            return $this->error('You are not authorized to view transcript history.', 403);
        }

        $studentUserId = (int) $request->query('student_id', $actor->id);

        if ($actorRole === 'student' && $studentUserId !== $actor->id) {
            return $this->error('Students can only view their own transcript history.', 403);
        }

        $verifications = TranscriptVerification::where('student_id', $studentUserId)
            ->where('document_type', 'transcript')
            ->orderByDesc('created_at')
            ->get()
            ->map(fn ($verification) => [
                'id' => $verification->id,
                'status' => $verification->status,
                'generated_at' => $verification->created_at,
                'expires_at' => $verification->expires_at,
                'scan_count' => $verification->scan_count,
                'pdf_url' => $verification->pdf_path ? Storage::disk('public')->url($verification->pdf_path) : null,
                'verify_url' => $this->verificationService->publicVerifyUrl($verification),
            ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Transcript history retrieved successfully.',
            'data' => $verifications,
        ]);
    }

    private function error(string $message, int $status): JsonResponse
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
        ], $status);
    }

    private function notify(int $userId, string $title, string $message, string $type, ?string $actionUrl = null): void
    {
        app(NotificationService::class)->create($userId, $title, $message, 'transcript', null, $actionUrl, now()->addMonth());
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
