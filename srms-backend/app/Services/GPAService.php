<?php

namespace App\Services;

use Illuminate\Support\Collection;

class GPAService
{
    public function calculateGpa(Collection $registrations): array
    {
        $validRegistrations = $registrations->filter(function ($registration) {
            return $registration->grade
                && $registration->grade->grade_point !== null
                && $registration->courseOffering
                && $registration->courseOffering->course
                && $registration->courseOffering->course->credit_hours > 0;
        });

        $totalCreditHours = 0.0;
        $totalQualityPoints = 0.0;

        $validRegistrations->each(function ($registration) use (&$totalCreditHours, &$totalQualityPoints) {
            $creditHours = floatval($registration->courseOffering->course->credit_hours);
            $totalCreditHours += $creditHours;
            $totalQualityPoints += $registration->grade->grade_point * $creditHours;
        });

        return [
            'total_credit_hours' => round($totalCreditHours, 2),
            'quality_points' => round($totalQualityPoints, 2),
            'gpa' => $totalCreditHours > 0 ? round($totalQualityPoints / $totalCreditHours, 2) : 0.0,
            'graded_courses' => $validRegistrations->count(),
        ];
    }

    public function buildTranscript(Collection $registrations): array
    {
        return $registrations
            ->groupBy(fn ($registration) => $registration->semester->id)
            ->map(function ($semesterRegistrations) {
                $semester = $semesterRegistrations->first()->semester;

                $grades = $semesterRegistrations->map(function ($registration) {
                    return [
                        'registration_id' => $registration->id,
                        'course_id' => $registration->courseOffering->course->id,
                        'course_code' => $registration->courseOffering->course->code,
                        'course_title' => $registration->courseOffering->course->title,
                        'credit_hours' => $registration->courseOffering->course->credit_hours,
                        'grade_letter' => optional($registration->grade)->grade_letter,
                        'grade_point' => optional($registration->grade)->grade_point,
                        'total_marks' => optional($registration->grade)->total_marks,
                        'status' => optional($registration->grade)->status,
                    ];
                });

                $semesterGpa = $this->calculateGpa($semesterRegistrations);

                return [
                    'semester_id' => $semester->id,
                    'semester_name' => $semester->name,
                    'year' => $semester->year,
                    'grades' => $grades->values(),
                    'semester_gpa' => $semesterGpa['gpa'],
                    'semester_credit_hours' => $semesterGpa['total_credit_hours'],
                ];
            })
            ->values()
            ->all();
    }
}
