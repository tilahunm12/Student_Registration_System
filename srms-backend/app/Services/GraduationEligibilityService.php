<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Student;

class GraduationEligibilityService
{
    public function check(Student $student): array
    {
        $student->loadMissing([
            'program.department',
            'registrations.courseOffering.course',
            'registrations.grade',
        ]);

        $passedRegistrations = $student->registrations
            ->filter(fn ($registration) => $registration->grade
                && in_array($registration->grade->status, ['registrar_approved', 'published', 'locked'], true)
                && (float) $registration->grade->grade_point >= 2.0);

        $completedCredits = $passedRegistrations->sum(fn ($registration) => (float) $registration->courseOffering?->course?->credit_hours);
        $requiredCredits = (float) ($student->program?->total_credits ?: 120);
        $gpa = app(GPAService::class)->calculateGpa($student->registrations);

        $passedCourseIds = $passedRegistrations
            ->pluck('courseOffering.course.id')
            ->filter()
            ->unique()
            ->values();

        $failedRequiredCourses = Course::query()
            ->where('department_id', $student->program?->department_id)
            ->whereIn('course_type', ['core', 'common'])
            ->whereNotIn('id', $passedCourseIds)
            ->orderBy('year_level')
            ->orderBy('semester')
            ->get(['id', 'code', 'title', 'credit_hours'])
            ->map(fn ($course) => [
                'id' => $course->id,
                'code' => $course->code,
                'title' => $course->title,
                'credit_hours' => $course->credit_hours,
            ])
            ->values();

        $eligible = $completedCredits >= $requiredCredits
            && $gpa['gpa'] >= 2.0
            && $failedRequiredCourses->isEmpty();

        return [
            'eligible' => $eligible,
            'completed_credits' => round($completedCredits, 2),
            'required_credits' => round($requiredCredits, 2),
            'missing_credits' => max(0, round($requiredCredits - $completedCredits, 2)),
            'gpa' => $gpa['gpa'],
            'minimum_gpa' => 2.0,
            'failed_required_courses' => $failedRequiredCourses,
            'recommendation' => $eligible
                ? 'Student appears eligible for graduation review.'
                : $this->recommendation($completedCredits, $requiredCredits, $gpa['gpa'], $failedRequiredCourses->count()),
        ];
    }

    private function recommendation(float $completedCredits, float $requiredCredits, float $gpa, int $missingRequiredCourses): string
    {
        if ($gpa < 2.0) {
            return 'Improve GPA above 2.0 before graduation clearance.';
        }

        if ($missingRequiredCourses > 0) {
            return 'Complete or retake all pending required courses.';
        }

        if ($completedCredits < $requiredCredits) {
            return 'Complete the remaining credit hour requirement.';
        }

        return 'Review academic record with registrar.';
    }
}
