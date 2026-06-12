<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AdminAnalyticsController;
use App\Http\Controllers\Api\AnnouncementController;
use App\Http\Controllers\Api\AttendanceAnalyticsController;
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\ChatbotController;
use App\Http\Controllers\Api\CourseRegistrationController;
use App\Http\Controllers\Api\GradeManagementController;
use App\Http\Controllers\Api\HealthController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\PublicLeaderboardController;
use App\Http\Controllers\Api\QRCodeAttendanceController;
use App\Http\Controllers\Api\StudentIDController;
use App\Http\Controllers\Api\StudentRegistrationController;
use App\Http\Controllers\Api\TranscriptController;
use App\Http\Controllers\Api\UserController;

// ─────────────────────────────────────────────
//  Health Check Routes (Public)
// ─────────────────────────────────────────────
Route::prefix('health')->group(function () {
    Route::get('/status', [HealthController::class, 'status']);
});

// ─────────────────────────────────────────────
//  Authentication Routes
// ─────────────────────────────────────────────
Route::prefix('auth')->group(function () {
    // Public routes
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    // Protected routes (require valid Sanctum token)
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/refresh', [AuthController::class, 'refresh']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });
});

Route::get('leaderboard', [PublicLeaderboardController::class, 'index']);

// ─────────────────────────────────────────────
//  User Management Routes
// ─────────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {
    Route::get('notifications', [NotificationController::class, 'index']);
    Route::get('notifications/latest', [NotificationController::class, 'latest']);
    Route::post('notifications/{notification}/read', [NotificationController::class, 'markAsRead']);
    Route::post('notifications/read-all', [NotificationController::class, 'markAllAsRead']);
    Route::delete('notifications/{notification}', [NotificationController::class, 'destroy']);

    Route::get('announcements', [AnnouncementController::class, 'index']);
    Route::middleware('role:admin,registrar')->group(function () {
        Route::post('announcements', [AnnouncementController::class, 'store']);
        Route::put('announcements/{announcement}', [AnnouncementController::class, 'update']);
        Route::delete('announcements/{announcement}', [AnnouncementController::class, 'destroy']);
    });

    Route::apiResource('users', UserController::class);

    Route::prefix('admin')->middleware('role:admin,registrar')->group(function () {
        Route::get('analytics', [AdminAnalyticsController::class, 'dashboard']);
        Route::get('analytics/export', [AdminAnalyticsController::class, 'export']);
        Route::get('at-risk-students', [AdminAnalyticsController::class, 'atRiskStudents']);
        Route::get('students/{student}/gpa-prediction', [AdminAnalyticsController::class, 'predict']);
        Route::get('students/{student}/graduation-eligibility', [AdminAnalyticsController::class, 'graduationEligibility']);
    });

    Route::post('chatbot/respond', [ChatbotController::class, 'respond']);
    Route::post('student-registration', [StudentRegistrationController::class, 'store']);
    Route::get('student-registration/pending', [StudentRegistrationController::class, 'pending']);
    Route::put('student-registration/{registration}/approve', [StudentRegistrationController::class, 'approve'])->middleware('role:admin,registrar');
    Route::put('student-registration/{registration}/reject', [StudentRegistrationController::class, 'reject'])->middleware('role:admin,registrar');
});

// ─────────────────────────────────────────────
//  Course Registration Routes
// ─────────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {
    Route::get('course-offerings/current', [CourseRegistrationController::class, 'currentOfferings']);
    Route::post('course-registration/register', [CourseRegistrationController::class, 'register']);
    Route::post('course-registration/drop', [CourseRegistrationController::class, 'drop']);
    Route::get('course-registration/my-courses', [CourseRegistrationController::class, 'myCourses']);
    Route::get('course-registration/my-timetable', [CourseRegistrationController::class, 'myTimetable']);

    Route::prefix('instructor')->group(function () {
        Route::get('course-offerings/{id}/students', [GradeManagementController::class, 'instructorCourseOfferingStudents']);
    });

    Route::prefix('grades')->group(function () {
        Route::post('store', [GradeManagementController::class, 'store']);
        Route::put('{grade}', [GradeManagementController::class, 'update']);
        Route::post('{grade}/submit', [GradeManagementController::class, 'submit']);
        Route::post('{grade}/approve', [GradeManagementController::class, 'approve']);
        Route::post('{grade}/reject', [GradeManagementController::class, 'reject']);
        Route::post('{grade}/lock', [GradeManagementController::class, 'lock']);
    });

    Route::prefix('student')->group(function () {
        Route::get('results', [GradeManagementController::class, 'studentResults']);
        Route::get('transcript', [GradeManagementController::class, 'studentTranscript']);
        Route::get('gpa', [GradeManagementController::class, 'studentGpa']);
        Route::get('transcript/pdf', [TranscriptController::class, 'downloadTranscriptPDF']);
        Route::get('transcript/history', [TranscriptController::class, 'getTranscriptHistory']);
    });

    Route::prefix('student-documents')->group(function () {
        Route::get('id-card/pdf', [StudentIDController::class, 'downloadStudentID']);
    });

    Route::get('student/id-card/pdf', [StudentIDController::class, 'downloadStudentID']);

    Route::prefix('attendance')->group(function () {
        Route::post('manual', [AttendanceController::class, 'manual'])->middleware('role:instructor,admin,registrar');
        Route::post('qr/generate', [QRCodeAttendanceController::class, 'generate'])->middleware('role:instructor');
        Route::post('qr/scan', [QRCodeAttendanceController::class, 'scan'])->middleware('role:student');
        Route::get('student', [AttendanceController::class, 'student'])->middleware('role:student');
        Route::get('course/{id}', [AttendanceController::class, 'course'])->middleware('role:instructor,admin,registrar');
        Route::get('analytics', [AttendanceAnalyticsController::class, 'index'])->middleware('role:admin,registrar');
    });
});

// ─────────────────────────────────────────────
//  Public Verification Routes (No Auth Required)
// ─────────────────────────────────────────────
Route::prefix('verify')->group(function () {
    Route::get('{token}', [\App\Http\Controllers\Api\VerificationController::class, 'verify'])->name('api.verify');
    Route::get('transcript/{token}', [\App\Http\Controllers\Api\VerificationController::class, 'verifyTranscript']);
    Route::get('student-id/{token}', [\App\Http\Controllers\Api\VerificationController::class, 'verifyStudentID']);
});
