<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\CourseOffering;
use App\Models\Department;
use App\Models\Grade;
use App\Models\Instructor;
use App\Models\Registration;
use App\Models\Semester;
use App\Models\Student;
use Illuminate\Support\Facades\Cache;

class AdminAnalyticsService
{
    public function __construct(
        private GraduationEligibilityService $graduationEligibility,
        private GpaPredictionService $gpaPrediction,
    ) {}

    public function dashboard(): array
    {
        return Cache::remember('admin_analytics_dashboard', now()->addMinutes(5), function () {
            return [
                'totals' => $this->totals(),
                'students_per_department' => $this->studentsPerDepartment(),
                'top_students_by_gpa' => $this->topStudentsByGpa(),
                'attendance_performance' => $this->attendancePerformance(),
                'semester_gpa_trends' => $this->semesterGpaTrends(),
                'course_failure_rates' => $this->courseFailureRates(),
                'graduation_eligibility' => $this->graduationEligibilityStats(),
                'registration_statistics' => $this->registrationStatisticsPerSemester(),
            ];
        });
    }

    public function atRiskStudents(int $limit = 50): array
    {
        return Student::with(['user', 'program.department', 'registrations.courseOffering.course', 'registrations.grade'])
            ->get()
            ->map(function (Student $student) {
                $prediction = $this->gpaPrediction->predictNextSemesterGPA($student);
                $reasons = [];

                if ($prediction['current_gpa'] < 2.0) {
                    $reasons[] = 'GPA below 2.0';
                }

                if ($prediction['attendance_percentage'] < 60) {
                    $reasons[] = 'Attendance below 60%';
                }

                if ($prediction['failed_courses'] >= 2) {
                    $reasons[] = 'Multiple failed courses';
                }

                if (empty($reasons) && $prediction['risk_level'] !== 'HIGH') {
                    return null;
                }

                return [
                    'student' => $prediction['student'],
                    'gpa' => $prediction['current_gpa'],
                    'predicted_gpa' => $prediction['predicted_gpa'],
                    'attendance' => $prediction['attendance_percentage'],
                    'failed_courses' => $prediction['failed_courses'],
                    'risk_level' => $prediction['risk_level'],
                    'risk_reason' => $reasons ?: ['Prediction model flagged high risk'],
                    'recommendation' => $prediction['recommendation'],
                ];
            })
            ->filter()
            ->sortBy([
                ['risk_level', 'desc'],
                ['gpa', 'asc'],
            ])
            ->take($limit)
            ->values()
            ->all();
    }

    public function publicLeaderboard(): array
    {
        return [
            'top_gpa_students' => $this->withMedals($this->topStudentsByGpa(10)),
            'department_rankings' => $this->studentsPerDepartment()
                ->sortByDesc('average_gpa')
                ->values()
                ->all(),
            'best_attendance_students' => $this->withMedals($this->attendanceLeaderboard()),
        ];
    }

    public function exportRows(): array
    {
        return collect($this->dashboard()['top_students_by_gpa'])
            ->map(fn ($student) => [
                'Student ID' => $student['student_id'],
                'Name' => $student['name'],
                'Department' => $student['department'],
                'Program' => $student['program'],
                'GPA' => $student['gpa'],
                'Credits' => $student['total_credit_hours'],
            ])
            ->all();
    }

    private function totals(): array
    {
        return [
            'students' => Student::count(),
            'instructors' => Instructor::count(),
            'departments' => Department::count(),
            'course_offerings' => CourseOffering::count(),
            'registrations' => Registration::count(),
        ];
    }

    private function studentsPerDepartment()
    {
        return Department::with(['programs.students.registrations.courseOffering.course', 'programs.students.registrations.grade'])
            ->withCount('programs')
            ->get()
            ->map(function (Department $department) {
                $students = $department->programs->flatMap->students;
                $gpas = $students->map(fn (Student $student) => app(GPAService::class)->calculateGpa($student->registrations)['gpa']);

                return [
                    'department_id' => $department->id,
                    'department' => $department->name,
                    'code' => $department->code,
                    'students' => $students->count(),
                    'programs' => $department->programs_count,
                    'average_gpa' => round((float) $gpas->avg(), 2),
                ];
            })
            ->values();
    }

    private function topStudentsByGpa(int $limit = 10)
    {
        return Student::with(['user', 'program.department', 'registrations.courseOffering.course', 'registrations.grade'])
            ->get()
            ->map(function (Student $student) {
                $gpa = app(GPAService::class)->calculateGpa($student->registrations);

                return [
                    'student_id' => $student->student_id,
                    'name' => $student->user?->full_name,
                    'department' => $student->program?->department?->name,
                    'program' => $student->program?->name,
                    'gpa' => $gpa['gpa'],
                    'total_credit_hours' => $gpa['total_credit_hours'],
                ];
            })
            ->sortByDesc('gpa')
            ->take($limit)
            ->values();
    }

    private function attendancePerformance(): array
    {
        $records = Attendance::all();
        $total = $records->count();
        $attended = $records->whereIn('status', ['present', 'late', 'excused'])->count();

        return [
            'total_records' => $total,
            'attendance_rate' => $total > 0 ? round(($attended / $total) * 100, 2) : 0.0,
            'present' => $records->where('status', 'present')->count(),
            'late' => $records->where('status', 'late')->count(),
            'absent' => $records->where('status', 'absent')->count(),
            'excused' => $records->where('status', 'excused')->count(),
        ];
    }

    private function semesterGpaTrends()
    {
        return Semester::with(['registrations.courseOffering.course', 'registrations.grade'])
            ->orderBy('start_date')
            ->get()
            ->map(function (Semester $semester) {
                $gpa = app(GPAService::class)->calculateGpa($semester->registrations);

                return [
                    'semester_id' => $semester->id,
                    'semester' => $semester->name,
                    'academic_year' => $semester->academic_year,
                    'average_gpa' => $gpa['gpa'],
                    'graded_courses' => $gpa['graded_courses'],
                ];
            })
            ->values();
    }

    private function courseFailureRates()
    {
        return CourseOffering::with(['course', 'semester', 'registrations.grade'])
            ->get()
            ->map(function (CourseOffering $offering) {
                $graded = $offering->registrations->filter->grade;
                $failed = $graded->filter(fn ($registration) => (float) $registration->grade->grade_point < 2.0 || strtoupper((string) $registration->grade->grade_letter) === 'F');

                return [
                    'course_offering_id' => $offering->id,
                    'course_code' => $offering->course?->code,
                    'course_title' => $offering->course?->title,
                    'semester' => $offering->semester?->name,
                    'graded_students' => $graded->count(),
                    'failed_students' => $failed->count(),
                    'failure_rate' => $graded->count() > 0 ? round(($failed->count() / $graded->count()) * 100, 2) : 0.0,
                ];
            })
            ->sortByDesc('failure_rate')
            ->take(20)
            ->values();
    }

    private function graduationEligibilityStats(): array
    {
        $students = Student::with(['user', 'program.department', 'registrations.courseOffering.course', 'registrations.grade'])->get();
        $checks = $students->map(fn (Student $student) => $this->graduationEligibility->check($student));

        return [
            'total_students' => $checks->count(),
            'eligible' => $checks->where('eligible', true)->count(),
            'not_eligible' => $checks->where('eligible', false)->count(),
            'eligible_percentage' => $checks->count() > 0 ? round(($checks->where('eligible', true)->count() / $checks->count()) * 100, 2) : 0.0,
        ];
    }

    private function registrationStatisticsPerSemester()
    {
        return Semester::withCount([
            'registrations',
            'registrations as approved_registrations_count' => fn ($query) => $query->where('status', 'approved'),
            'registrations as rejected_registrations_count' => fn ($query) => $query->where('status', 'rejected'),
            'registrations as dropped_registrations_count' => fn ($query) => $query->where('status', 'dropped'),
        ])
            ->orderBy('start_date')
            ->get()
            ->map(fn (Semester $semester) => [
                'semester_id' => $semester->id,
                'semester' => $semester->name,
                'academic_year' => $semester->academic_year,
                'total' => $semester->registrations_count,
                'approved' => $semester->approved_registrations_count,
                'rejected' => $semester->rejected_registrations_count,
                'dropped' => $semester->dropped_registrations_count,
            ]);
    }

    private function attendanceLeaderboard()
    {
        return Student::with(['user', 'program.department'])
            ->get()
            ->map(function (Student $student) {
                $records = Attendance::whereHas('registration', fn ($query) => $query->where('student_id', $student->id))->get();
                $attended = $records->whereIn('status', ['present', 'late', 'excused'])->count();

                return [
                    'student_id' => $student->student_id,
                    'name' => $student->user?->full_name,
                    'department' => $student->program?->department?->name,
                    'attendance_percentage' => $records->count() > 0 ? round(($attended / $records->count()) * 100, 2) : 0.0,
                ];
            })
            ->sortByDesc('attendance_percentage')
            ->take(10)
            ->values();
    }

    private function withMedals($rows)
    {
        $medals = ['Gold', 'Silver', 'Bronze'];

        return collect($rows)->values()->map(function ($row, int $index) use ($medals) {
            $row['rank'] = $index + 1;
            $row['medal'] = $medals[$index] ?? null;
            return $row;
        })->all();
    }
}
