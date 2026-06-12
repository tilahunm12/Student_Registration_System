<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Services\AdminAnalyticsService;
use App\Services\GpaPredictionService;
use App\Services\GraduationEligibilityService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminAnalyticsController extends Controller
{
    public function __construct(
        private AdminAnalyticsService $analytics,
        private GpaPredictionService $gpaPrediction,
        private GraduationEligibilityService $graduationEligibility,
    ) {}

    public function dashboard(): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'message' => 'Admin analytics dashboard retrieved successfully.',
            'data' => $this->analytics->dashboard(),
        ]);
    }

    public function atRiskStudents(Request $request): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'message' => 'At-risk students retrieved successfully.',
            'data' => $this->analytics->atRiskStudents((int) $request->input('limit', 50)),
        ]);
    }

    public function predict(Student $student): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'message' => 'GPA prediction generated successfully.',
            'data' => $this->gpaPrediction->predictNextSemesterGPA($student),
        ]);
    }

    public function graduationEligibility(Student $student): JsonResponse
    {
        $student->load('user', 'program.department');

        return response()->json([
            'status' => 'success',
            'message' => 'Graduation eligibility checked successfully.',
            'data' => [
                'student' => [
                    'id' => $student->id,
                    'student_id' => $student->student_id,
                    'name' => $student->user?->full_name,
                    'department' => $student->program?->department?->name,
                    'program' => $student->program?->name,
                ],
                'eligibility' => $this->graduationEligibility->check($student),
            ],
        ]);
    }

    public function export(Request $request): StreamedResponse|\Illuminate\Http\Response
    {
        $format = strtolower((string) $request->input('format', 'csv'));
        $rows = $this->analytics->exportRows();

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('analytics.admin-summary', [
                'dashboard' => $this->analytics->dashboard(),
                'rows' => $rows,
                'generatedAt' => now(),
            ])->setPaper('a4', 'landscape');

            return response($pdf->output(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="srms-analytics-summary.pdf"',
            ]);
        }

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Student ID', 'Name', 'Department', 'Program', 'GPA', 'Credits']);

            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }

            fclose($handle);
        }, 'srms-analytics-export.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }
}
