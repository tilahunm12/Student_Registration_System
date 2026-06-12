<?php

namespace App\Services;

use App\Models\TranscriptVerification;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class StudentIDService
{
    public function __construct(
        private QRVerificationService $verificationService,
    ) {}

    public function generateStudentID(User $student, TranscriptVerification $verification): string
    {
        $student->load(['student.program.department']);

        $verificationUrl = $this->verificationService->publicVerifyUrl($verification);
        $qrCode = QrCode::format('svg')->size(90)->generate($verificationUrl);

        $pdf = Pdf::loadView('idcards.student-id-card', [
            'student' => $student,
            'profile' => $student->student,
            'qrCode' => $qrCode,
            'verification' => $verification,
            'verificationUrl' => $verificationUrl,
            'validUntil' => now()->addYear(),
            'issueDate' => now(),
        ])->setPaper('a4', 'landscape')->setOption([
            'dpi' => 300,
            'defaultFont' => 'DejaVu Sans',
        ]);

        Storage::disk('public')->makeDirectory('idcards');

        $filename = 'idcard_' . $student->id . '_' . now()->format('YmdHis') . '.pdf';
        $path = 'idcards/' . $filename;

        Storage::disk('public')->put($path, $pdf->output());

        return $path;
    }
}
