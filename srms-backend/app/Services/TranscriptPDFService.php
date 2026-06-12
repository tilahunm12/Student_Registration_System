<?php

namespace App\Services;

use App\Models\TranscriptVerification;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class TranscriptPDFService
{
    public function __construct(
        private GPAService $gpaService,
        private QRVerificationService $verificationService,
    ) {}

    public function generateTranscriptPDF(User $student, TranscriptVerification $verification): string
    {
        $student->load([
            'student.program.department',
            'student.registrations' => function ($query) {
                $query->where('status', 'approved')
                    ->whereHas('grade', fn ($gradeQuery) => $gradeQuery->whereIn('status', [
                        'registrar_approved',
                        'published',
                        'locked',
                    ]))
                    ->with([
                        'semester',
                        'courseOffering.course',
                        'grade',
                    ])
                    ->orderBy('semester_id');
            },
        ]);

        $registrations = $student->student?->registrations ?? collect();
        $transcript = $this->gpaService->buildTranscript($registrations);
        $cumulativeGpa = $this->gpaService->calculateGpa($registrations);
        $verificationUrl = $this->verificationService->publicVerifyUrl($verification);
        $qrCode = QrCode::format('svg')->size(130)->generate($verificationUrl);

        $pdf = Pdf::loadView('transcripts.official-transcript', [
            'student' => $student,
            'profile' => $student->student,
            'transcript' => $transcript,
            'cumulativeGpa' => $cumulativeGpa,
            'qrCode' => $qrCode,
            'verification' => $verification,
            'verificationUrl' => $verificationUrl,
            'issueDate' => now(),
        ])->setPaper('a4')->setOption([
            'dpi' => 150,
            'defaultFont' => 'DejaVu Sans',
            'isRemoteEnabled' => true,
        ]);

        Storage::disk('public')->makeDirectory('transcripts');

        $filename = 'transcript_' . $student->id . '_' . now()->format('YmdHis') . '.pdf';
        $path = 'transcripts/' . $filename;

        Storage::disk('public')->put($path, $pdf->output());

        return $path;
    }

    public function regenerateActiveTranscriptsForStudent(User $student): void
    {
        $verifications = TranscriptVerification::where('student_id', $student->id)
            ->where('document_type', 'transcript')
            ->where('status', 'active')
            ->get();

        foreach ($verifications as $verification) {
            if ($verification->pdf_path) {
                Storage::disk('public')->delete($verification->pdf_path);
            }

            $verification->update([
                'pdf_path' => $this->generateTranscriptPDF($student, $verification),
            ]);
        }
    }
}
