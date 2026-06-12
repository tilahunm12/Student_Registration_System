<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;

/**
 * Base API Controller with standardized response formatting
 */
class BaseApiController
{
    /**
     * Success response
     */
    public function successResponse(
        $data = null,
        string $message = 'Success',
        int $statusCode = 200
    ): JsonResponse {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
            'timestamp' => now()->toIso8601String(),
        ], $statusCode);
    }

    /**
     * Error response
     */
    public function errorResponse(
        string $message = 'Error',
        int $statusCode = 400,
        $errors = null
    ): JsonResponse {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
            'timestamp' => now()->toIso8601String(),
        ], $statusCode);
    }

    /**
     * Validation error response
     */
    public function validationErrorResponse(array $errors): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Validation failed',
            'errors' => $errors,
            'timestamp' => now()->toIso8601String(),
        ], 422);
    }

    /**
     * Paginated response
     */
    public function paginatedResponse(
        $items,
        string $message = 'Success',
        int $statusCode = 200
    ): JsonResponse {
        $pagination = [
            'total' => $items->total() ?? 0,
            'per_page' => $items->perPage() ?? 0,
            'current_page' => $items->currentPage() ?? 1,
            'last_page' => $items->lastPage() ?? 1,
        ];

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $items->items(),
            'pagination' => $pagination,
            'timestamp' => now()->toIso8601String(),
        ], $statusCode);
    }

    /**
     * Created response
     */
    public function createdResponse($data, string $message = 'Resource created successfully'): JsonResponse
    {
        return $this->successResponse($data, $message, 201);
    }

    /**
     * No content response
     */
    public function noContentResponse(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Operation completed successfully',
            'timestamp' => now()->toIso8601String(),
        ], 204);
    }

    /**
     * Unauthorized response
     */
    public function unauthorizedResponse(string $message = 'Unauthorized'): JsonResponse
    {
        return $this->errorResponse($message, 401);
    }

    /**
     * Forbidden response
     */
    public function forbiddenResponse(string $message = 'Forbidden'): JsonResponse
    {
        return $this->errorResponse($message, 403);
    }

    /**
     * Not found response
     */
    public function notFoundResponse(string $message = 'Resource not found'): JsonResponse
    {
        return $this->errorResponse($message, 404);
    }

    /**
     * Server error response
     */
    public function serverErrorResponse(string $message = 'Internal server error'): JsonResponse
    {
        return $this->errorResponse($message, 500);
    }
}
