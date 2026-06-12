<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class HealthController extends BaseApiController
{
    /**
     * Get system health status
     */
    public function status(): JsonResponse
    {
        $health = [
            'status' => 'healthy',
            'timestamp' => now(),
            'checks' => [
                'database' => $this->checkDatabase(),
                'cache' => $this->checkCache(),
                'storage' => $this->checkStorage(),
                'memory' => $this->checkMemory(),
                'uptime' => $this->checkUptime(),
            ],
        ];

        // Determine overall status
        $failedChecks = collect($health['checks'])->where('status', '!=', 'healthy');
        if ($failedChecks->isNotEmpty()) {
            $criticalFails = $failedChecks->where('status', 'critical');
            $health['status'] = $criticalFails->isNotEmpty() ? 'critical' : 'degraded';
        }

        return $this->successResponse($health);
    }

    /**
     * Check database status
     */
    private function checkDatabase(): array
    {
        try {
            $startTime = microtime(true);
            DB::connection()->getPdo();
            $responseTime = (microtime(true) - $startTime) * 1000;

            return [
                'status' => 'healthy',
                'message' => 'Database connection successful',
                'response_time_ms' => round($responseTime, 2),
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'critical',
                'message' => 'Database connection failed: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Check cache status
     */
    private function checkCache(): array
    {
        try {
            $testKey = 'health_check_' . time();
            Cache::put($testKey, 'test', 10);
            $value = Cache::get($testKey);
            Cache::forget($testKey);

            if ($value === 'test') {
                return [
                    'status' => 'healthy',
                    'message' => 'Cache driver operational',
                    'driver' => config('cache.default'),
                ];
            }

            return [
                'status' => 'degraded',
                'message' => 'Cache read/write issue',
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'degraded',
                'message' => 'Cache check failed: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Check storage status
     */
    private function checkStorage(): array
    {
        try {
            $disk = Storage::disk('local');
            $testFile = 'health_check_' . time() . '.txt';

            // Try to write
            $disk->put($testFile, 'test');

            // Try to read
            $content = $disk->get($testFile);

            // Clean up
            $disk->delete($testFile);

            if ($content === 'test') {
                $freeSpace = disk_free_space(storage_path());
                $totalSpace = disk_total_space(storage_path());
                $usagePercent = round(($totalSpace - $freeSpace) / $totalSpace * 100, 2);

                return [
                    'status' => 'healthy',
                    'message' => 'Storage operational',
                    'usage_percent' => $usagePercent,
                    'free_space_gb' => round($freeSpace / (1024 ** 3), 2),
                ];
            }

            return [
                'status' => 'degraded',
                'message' => 'Storage read/write issue',
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'degraded',
                'message' => 'Storage check failed: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Check memory usage
     */
    private function checkMemory(): array
    {
        $used = memory_get_usage(true);
        $peak = memory_get_peak_usage(true);
        $limit = intval(ini_get('memory_limit')) * 1024 * 1024;

        $usagePercent = round($used / $limit * 100, 2);

        $status = 'healthy';
        if ($usagePercent > 90) {
            $status = 'critical';
        } elseif ($usagePercent > 75) {
            $status = 'degraded';
        }

        return [
            'status' => $status,
            'used_mb' => round($used / (1024 * 1024), 2),
            'peak_mb' => round($peak / (1024 * 1024), 2),
            'limit_mb' => round($limit / (1024 * 1024), 2),
            'usage_percent' => $usagePercent,
        ];
    }

    /**
     * Check server uptime
     */
    private function checkUptime(): array
    {
        try {
            if (function_exists('shell_exec')) {
                $uptime = shell_exec('uptime');
                return [
                    'status' => 'healthy',
                    'message' => trim($uptime),
                ];
            }

            return [
                'status' => 'healthy',
                'message' => 'Uptime data not available',
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'healthy',
                'message' => 'Uptime check unavailable',
            ];
        }
    }

    /**
     * Get active users count
     */
    public function activeUsers(): JsonResponse
    {
        try {
            // Count active sessions in last 5 minutes
            $activeCount = DB::table('personal_access_tokens')
                ->where('created_at', '>', now()->subMinutes(5))
                ->count();

            return $this->successResponse([
                'active_users' => $activeCount,
                'timestamp' => now(),
            ]);
        } catch (\Exception $e) {
            return $this->serverErrorResponse('Failed to fetch active users');
        }
    }
}
