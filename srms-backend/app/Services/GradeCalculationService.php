<?php

namespace App\Services;

class GradeCalculationService
{
    public function calculate(array $marks): array
    {
        $assignment = $this->normalize($marks['assignment'] ?? 0);
        $quiz = $this->normalize($marks['quiz'] ?? 0);
        $midExam = $this->normalize($marks['mid_exam'] ?? 0);
        $finalExam = $this->normalize($marks['final_exam'] ?? 0);

        $continuousAssessment = $assignment + $quiz;
        $totalMarks = $continuousAssessment + $midExam + $finalExam;
        $gradeLetter = $this->calculateLetterGrade($totalMarks);
        $gradePoint = $this->calculateGradePoint($totalMarks);

        return [
            'assignment' => $assignment,
            'quiz' => $quiz,
            'continuous_assessment' => $continuousAssessment,
            'mid_exam' => $midExam,
            'final_exam' => $finalExam,
            'total_marks' => round($totalMarks, 2),
            'grade_letter' => $gradeLetter,
            'grade_point' => $gradePoint,
        ];
    }

    protected function normalize(mixed $value): float
    {
        return round(max(0, min(100, floatval($value))), 2);
    }

    protected function calculateLetterGrade(float $score): string
    {
        return match (true) {
            $score >= 90 => 'A',
            $score >= 85 => 'A-',
            $score >= 80 => 'B+',
            $score >= 75 => 'B',
            $score >= 70 => 'B-',
            $score >= 65 => 'C+',
            $score >= 60 => 'C',
            $score >= 50 => 'D',
            default => 'F',
        };
    }

    protected function calculateGradePoint(float $score): float
    {
        return match (true) {
            $score >= 90 => 4.0,
            $score >= 85 => 3.7,
            $score >= 80 => 3.3,
            $score >= 75 => 3.0,
            $score >= 70 => 2.7,
            $score >= 65 => 2.3,
            $score >= 60 => 2.0,
            $score >= 50 => 1.0,
            default => 0.0,
        };
    }
}
