<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

/**
 * Log sensitive operations for audit trail
 */
class AuditLogging
{
    protected $sensitiveRoutes = [
        'grades.*',
        'admin/student-registration*',
        'users*',
        'course-registration/drop*',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Only log mutations (POST, PUT, DELETE)
        if (in_array($request->method(), ['POST', 'PUT', 'DELETE'])) {
            $user = Auth::user();
            $routeName = $request->route()?->getName() ?? $request->path();

            // Check if this is a sensitive route
            if ($this->isSensitiveRoute($routeName)) {
                $this->logAuditEvent($user, $request, $response);
            }
        }

        return $response;
    }

    protected function isSensitiveRoute(string $route): bool
    {
        foreach ($this->sensitiveRoutes as $pattern) {
            if (str()->is($pattern, $route)) {
                return true;
            }
        }
        return false;
    }

    protected function logAuditEvent($user, Request $request, Response $response): void
    {
        try {
            $logData = [
                'user_id' => $user?->id,
                'user_email' => $user?->email,
                'action' => $request->method(),
                'resource' => $request->path(),
                'method' => $request->route()?->getName() ?? 'unknown',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'request_data' => $this->sanitizeData($request->all()),
                'response_status' => $response->getStatusCode(),
                'timestamp' => now(),
            ];

            // Store in database if AuditLog model exists
            if (class_exists('App\Models\AuditLog')) {
                DB::table('audit_logs')->insert([
                    'user_id' => $logData['user_id'],
                    'action' => $logData['action'],
                    'resource' => $logData['resource'],
                    'details' => json_encode($logData),
                    'ip_address' => $logData['ip_address'],
                    'created_at' => $logData['timestamp'],
                    'updated_at' => $logData['timestamp'],
                ]);
            }

            // Also log to application logs
            \Log::info('Audit: ' . $logData['action'] . ' ' . $logData['resource'], $logData);
        } catch (\Exception $e) {
            \Log::error('Audit logging failed: ' . $e->getMessage());
        }
    }

    protected function sanitizeData(array $data): array
    {
        $sensitive = ['password', 'token', 'secret', 'api_key', 'credit_card'];

        foreach ($data as $key => &$value) {
            if (in_array(strtolower($key), $sensitive)) {
                $value = '***REDACTED***';
            } elseif (is_array($value)) {
                $value = $this->sanitizeData($value);
            }
        }

        return $data;
    }
}
