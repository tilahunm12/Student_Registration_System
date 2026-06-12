<?php

namespace App\Exceptions;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    protected $dontReport = [
        // Exceptions that should not be reported
    ];

    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    public function render($request, Throwable $exception)
    {
        // Handle JSON requests
        if ($request->expectsJson()) {
            return $this->handleJsonException($exception);
        }

        return parent::render($request, $exception);
    }

    protected function handleJsonException(Throwable $exception): JsonResponse
    {
        $isDevelopment = config('app.debug');

        // Validation exception
        if ($exception instanceof ValidationException) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $exception->errors(),
                'timestamp' => now()->toIso8601String(),
            ], 422);
        }

        // Authentication exception
        if ($exception instanceof AuthenticationException) {
            return response()->json([
                'success' => false,
                'message' => $exception->getMessage() ?: 'Unauthenticated.',
                'errors' => null,
                'timestamp' => now()->toIso8601String(),
            ], 401);
        }

        // Authorization exception
        if ($exception instanceof AuthorizationException) {
            return response()->json([
                'success' => false,
                'message' => $exception->getMessage() ?: 'This action is unauthorized.',
                'errors' => null,
                'timestamp' => now()->toIso8601String(),
            ], 403);
        }

        // Not Found HTTP exception (e.g., model not found, route not found)
        if ($exception instanceof NotFoundHttpException) {
            return response()->json([
                'success' => false,
                'message' => $exception->getMessage() ?: 'Resource not found.',
                'errors' => null,
                'timestamp' => now()->toIso8601String(),
            ], 404);
        }

        // Method Not Allowed HTTP exception
        if ($exception instanceof MethodNotAllowedHttpException) {
            return response()->json([
                'success' => false,
                'message' => $exception->getMessage() ?: 'Method not allowed.',
                'errors' => null,
                'timestamp' => now()->toIso8601String(),
            ], 405);
        }

        // HTTP exception (generic)
        if ($exception instanceof HttpException) {
            return response()->json([
                'success' => false,
                'message' => $exception->getMessage() ?: $this->getHttpExceptionMessage($exception->getStatusCode()),
                'errors' => null,
                'timestamp' => now()->toIso8601String(),
            ], $exception->getStatusCode());
        }

        // Database query exception
        if ($exception instanceof QueryException) {
            return response()->json([
                'success' => false,
                'message' => $isDevelopment
                    ? $exception->getMessage()
                    : 'A database error occurred.',
                'errors' => null,
                'debug' => $isDevelopment ? [
                    'exception' => class_basename($exception),
                    'file' => $exception->getFile(),
                    'line' => $exception->getLine(),
                    'trace' => $exception->getTrace(),
                ] : null,
                'timestamp' => now()->toIso8601String(),
            ], 500);
        }

        // Catch-all for other exceptions
        return response()->json([
            'success' => false,
            'message' => $isDevelopment
                ? $exception->getMessage()
                : 'An internal server error occurred. Please try again later.',
            'errors' => null,
            'debug' => $isDevelopment ? [
                'exception' => class_basename($exception),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
                'trace' => $exception->getTrace(),
            ] : null,
            'timestamp' => now()->toIso8601String(),
        ], 500);
    }

    protected function getHttpExceptionMessage(int $statusCode): string
    {
        return match ($statusCode) {
            400 => 'Bad request',
            401 => 'Unauthorized',
            403 => 'Forbidden',
            404 => 'Resource not found',
            405 => 'Method not allowed',
            408 => 'Request timeout',
            429 => 'Too many requests',
            500 => 'Internal server error',
            502 => 'Bad gateway',
            503 => 'Service unavailable',
            504 => 'Gateway timeout',
            default => 'An error occurred',
        };
    }
}
