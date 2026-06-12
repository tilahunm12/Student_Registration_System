<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Student;

class GpaPredictionService
{
    public function predictNextSemesterGPA(Student $student): array
    {
        $student->loadMissing([
            'user',
            'program.department',
            'registrations.courseOffering.course',
            'registrations.grade',
        ]);

        $gpa = app(GPAService::class)->calculateGpa($student->registrations);
        $grades = $student->registrations->pluck('grade')->filter();

        $attendancePercentage = $this->attendancePercentage($student);
        $assignmentAverage = round((float) $grades->avg('assignment'), 2);
        $quizAverage = round((float) $grades->avg('quiz'), 2);
        $midAverage = round((float) $grades->avg('mid_exam'), 2);
        $finalAverage = round((float) $grades->avg('final_exam'), 2);
        $failedCourses = $grades->filter(fn ($grade) => (float) $grade->grade_point < 2.0 || strtoupper((string) $grade->grade_letter) === 'F')->count();

        $courseworkScore = $this->scoreToGpaScale(($assignmentAverage + $quizAverage) / 2);
        $examScore = $this->scoreToGpaScale(($midAverage + $finalAverage) / 2);
        $attendanceScore = ($attendancePercentage / 100) * 4;

        $predicted = ($gpa['gpa'] * 0.50)
            + ($attendanceScore * 0.20)
            + ($courseworkScore * 0.15)
            + ($examScore * 0.15);

        $predicted = max(0, min(4, round($predicted, 2)));
        $riskLevel = $this->riskLevel($predicted, $attendancePercentage, $failedCourses);

        return [
            'student' => [
                'id' => $student->id,
                'student_id' => $student->student_id,
                'name' => $student->user?->full_name,
                'department' => $student->program?->department?->name,
                'program' => $student->program?->name,
            ],
            'predicted_gpa' => $predicted,
            'current_gpa' => $gpa['gpa'],
            'attendance_percentage' => round($attendancePercentage, 2),
            'assignment_average' => $assignmentAverage,
            'quiz_average' => $quizAverage,
            'mid_exam_average' => $midAverage,
            'final_exam_average' => $finalAverage,
            'failed_courses' => $failedCourses,
            'risk_level' => $riskLevel,
            'recommendation' => $this->recommendation($riskLevel, $attendancePercentage, $failedCourses),
        ];
    }

    private function attendancePercentage(Student $student): float
    {
        $records = Attendance::whereHas('registration', fn ($query) => $query->where('student_id', $student->id))->get();

        if ($records->isEmpty()) {
            return 0.0;
        }

        $attended = $records->whereIn('status', ['present', 'late', 'excused'])->count();

        return ($attended / $records->count()) * 100;
    }

    private function scoreToGpaScale(float $score): float
    {
        if ($score <= 0) {
            return 0;
        }

        return max(0, min(4, ($score / 100) * 4));
    }

    private function riskLevel(float $predictedGpa, float $attendance, int $failedCourses): string
    {
        if ($predictedGpa < 2.0 || $attendance < 60 || $failedCourses >= 3) {
            return 'HIGH';
        }

        if ($predictedGpa < 2.7 || $attendance < 75 || $failedCourses >= 1) {
            return 'MEDIUM';
        }

        return 'LOW';
    }

    private function recommendation(string $riskLevel, float $attendance, int $failedCourses): string
    {
        if ($attendance < 75) {
            return 'Improve attendance and meet instructors during office hours.';
        }

        if ($failedCourses > 0) {
            return 'Retake failed courses and reduce course load next semester.';
        }

        return $riskLevel === 'LOW'
            ? 'Maintain current academic habits and continue monitoring performance.'
            : 'Increase study time and seek academic advising before registration.';
    }
}
