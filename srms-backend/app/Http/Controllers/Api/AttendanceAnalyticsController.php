<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AttendanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AttendanceAnalyticsController extends Controller
{
    public function __construct(
        private AttendanceService $attendanceService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $departmentId = $request->filled('department_id') ? (int) $request->input('department_id') : null;

        return response()->json([
            'status' => 'success',
            'message' => 'Attendance analytics retrieved successfully.',
            'data' => $this->attendanceService->analytics($departmentId),
        ]);
    }
}
