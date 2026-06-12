<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\QRVerificationService;
use Illuminate\Http\JsonResponse;

class VerificationController extends Controller
{
    public function __construct(
        private QRVerificationService $verificationService,
    ) {}

    public function verify(string $token): JsonResponse
    {
        return $this->verificationResponse($token);
    }

    public function verifyTranscript(string $token): JsonResponse
    {
        return $this->verificationResponse($token, 'transcript');
    }

    public function verifyStudentID(string $token): JsonResponse
    {
        return $this->verificationResponse($token, 'student_id');
    }

    private function verificationResponse(string $token, ?string $expectedType = null): JsonResponse
    {
        $details = $this->verificationService->getVerificationDetails($token);

        if (! $details || ($expectedType && $details['document_type'] !== $expectedType)) {
            return response()->json([
                'status' => 'error',
                'verified' => false,
                'message' => 'Invalid, expired, revoked, or mismatched verification token.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Verification completed successfully.',
            'data' => $details,
        ]);
    }
}
