<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AttendanceQrSessionResource;
use App\Http\Resources\AttendanceResource;
use App\Models\CourseOffering;
use App\Services\AttendanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class QRCodeAttendanceController extends Controller
{
    public function __construct(
        private AttendanceService $attendanceService,
    ) {}

    public function generate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'course_offering_id' => ['required', 'exists:course_offerings,id'],
            'ttl_seconds' => ['nullable', 'integer', 'min:30', 'max:300'],
        ]);

        $courseOffering = CourseOffering::with('course', 'instructor.user')->findOrFail($validated['course_offering_id']);
        $user = $request->user()->loadMissing('role', 'instructor');

        if ($user->role?->name !== 'instructor' || $user->instructor?->id !== $courseOffering->instructor_id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Only the assigned instructor can generate attendance QR codes.',
            ], 403);
        }

        $payload = $this->attendanceService->generateQrSession(
            $courseOffering,
            $user,
            (int) ($validated['ttl_seconds'] ?? 60),
            $request->ip(),
            $request->userAgent()
        );

        $this->attendanceService->logActivity($user, 'attendance_qr_generated', 'attendance', "Attendance QR generated for course offering ID {$courseOffering->id}.", [
            'qr_session_id' => $payload['session']->id,
            'course_offering_id' => $courseOffering->id,
            'expires_at' => $payload['session']->expires_at,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Attendance QR generated successfully.',
            'data' => [
                'session' => new AttendanceQrSessionResource($payload['session']),
                'token' => $payload['token'],
                'qr_svg' => $payload['qr_svg'],
                'expires_in_seconds' => $payload['expires_in_seconds'],
            ],
        ], 201);
    }

    public function scan(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
        ]);

        try {
            $attendance = $this->attendanceService->scanQr(
                $validated['token'],
                $request->user(),
                $request->ip(),
                $request->userAgent()
            );
        } catch (\RuntimeException $exception) {
            return response()->json([
                'status' => 'error',
                'message' => $exception->getMessage(),
            ], 422);
        }

        $this->attendanceService->logActivity($request->user(), 'attendance_qr_scanned', 'attendance', "Attendance QR scanned by user ID {$request->user()->id}.", [
            'attendance_id' => $attendance->id,
            'course_offering_id' => $attendance->course_offering_id,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Attendance marked successfully.',
            'data' => new AttendanceResource($attendance),
        ], 201);
    }
}
