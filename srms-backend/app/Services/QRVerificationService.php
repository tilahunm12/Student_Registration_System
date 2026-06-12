<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\TranscriptVerification;
use App\Models\User;
use Illuminate\Support\Str;

class QRVerificationService
{
    public function generateVerificationToken(User $student, string $documentType = 'transcript'): TranscriptVerification
    {
        $documentType = $this->normalizeDocumentType($documentType);

        TranscriptVerification::where('student_id', $student->id)
            ->where('document_type', $documentType)
            ->where('status', 'active')
            ->update(['status' => 'revoked']);

        return TranscriptVerification::create([
            'student_id' => $student->id,
            'verification_token' => Str::random(64),
            'document_type' => $documentType,
            'status' => 'active',
            'scan_count' => 0,
            'expires_at' => now()->addYear(),
        ]);
    }

    public function verifyToken(string $token): ?TranscriptVerification
    {
        $verification = TranscriptVerification::with('student.student.program.department')
            ->where('verification_token', $token)
            ->first();

        if (! $verification) {
            return null;
        }

        if ($verification->isExpired()) {
            $verification->update(['status' => 'expired']);
            return null;
        }

        if ($verification->status !== 'active') {
            return null;
        }

        $verification->recordScan();
        $this->logScan($verification);

        return $verification->fresh('student.student.program.department');
    }

    public function getVerificationDetails(string $token): ?array
    {
        $verification = $this->verifyToken($token);

        if (! $verification) {
            return null;
        }

        $student = $verification->student;
        $studentProfile = $student->student;

        return [
            'verified' => true,
            'document_type' => $verification->document_type,
            'student' => [
                'id' => $student->id,
                'student_id' => $studentProfile?->student_id ?? str_pad((string) $student->id, 8, '0', STR_PAD_LEFT),
                'name' => $student->full_name,
                'email' => $student->email,
                'department' => $studentProfile?->program?->department?->name ?? 'N/A',
                'program' => $studentProfile?->program?->name ?? 'N/A',
                'status' => $studentProfile?->status ?? ($student->is_active ? 'active' : 'inactive'),
            ],
            'document' => [
                'status' => 'authentic',
                'issue_status' => $verification->status,
                'issued_date' => $verification->created_at->format('Y-m-d'),
                'expires_date' => $verification->expires_at->format('Y-m-d'),
                'scans' => $verification->scan_count,
                'pdf_path' => $verification->pdf_path,
            ],
        ];
    }

    public function revokeToken(string $token): bool
    {
        $verification = TranscriptVerification::where('verification_token', $token)->first();

        if (! $verification) {
            return false;
        }

        $verification->update(['status' => 'revoked']);

        return true;
    }

    public function publicVerifyUrl(TranscriptVerification $verification): string
    {
        return route('verify.public', ['token' => $verification->verification_token]);
    }

    private function normalizeDocumentType(string $documentType): string
    {
        return in_array($documentType, ['transcript', 'student_id'], true)
            ? $documentType
            : 'transcript';
    }

    private function logScan(TranscriptVerification $verification): void
    {
        ActivityLog::create([
            'user_id' => null,
            'action' => 'qr_verified',
            'module' => 'verification',
            'description' => ucfirst(str_replace('_', ' ', $verification->document_type)) . " QR verified for user ID {$verification->student_id}.",
            'ip_address' => request()?->ip(),
            'user_agent' => request()?->userAgent(),
            'request_method' => request()?->method(),
            'url' => request()?->fullUrl(),
            'status' => 'success',
        ]);
    }
}
