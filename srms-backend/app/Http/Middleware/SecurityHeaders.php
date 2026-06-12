<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Add security headers to all responses
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // X-Content-Type-Options: Prevent MIME type sniffing
        $response->header('X-Content-Type-Options', 'nosniff');

        // X-Frame-Options: Prevent clickjacking
        $response->header('X-Frame-Options', 'SAMEORIGIN');

        // X-XSS-Protection: Enable browser XSS filtering
        $response->header('X-XSS-Protection', '1; mode=block');

        // Referrer-Policy: Control referrer information
        $response->header('Referrer-Policy', 'strict-origin-when-cross-origin');

        // Permissions-Policy: Control browser features
        $response->header(
            'Permissions-Policy',
            'geolocation=(), microphone=(), camera=(), payment=(), usb=()'
        );

        // Strict-Transport-Security: Force HTTPS
        if (config('app.env') === 'production') {
            $response->header(
                'Strict-Transport-Security',
                'max-age=31536000; includeSubDomains'
            );
        }

        // Content-Security-Policy: Prevent XSS and injection attacks
        $csp = "default-src 'self'; "
            . "script-src 'self' 'unsafe-inline' 'unsafe-eval' cdn.jsdelivr.net; "
            . "style-src 'self' 'unsafe-inline' cdn.jsdelivr.net; "
            . "img-src 'self' data: https:; "
            . "font-src 'self' cdn.jsdelivr.net; "
            . "connect-src 'self' https:; "
            . "frame-ancestors 'self'; "
            . "base-uri 'self'; "
            . "form-action 'self'";

        if (config('app.env') !== 'production') {
            $response->header('Content-Security-Policy', $csp);
        }

        return $response;
    }
}
