<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AdminAnalyticsService;
use Illuminate\Http\JsonResponse;

class PublicLeaderboardController extends Controller
{
    public function __construct(
        private AdminAnalyticsService $analytics,
    ) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'message' => 'Public leaderboard retrieved successfully.',
            'data' => $this->analytics->publicLeaderboard(),
        ]);
    }
}
