<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Http\JsonResponse;

final class ApiResponse
{
    /**
     * Build a standardized JSON success response.
     */
    public static function success(
        mixed $data = null,
        string $message = 'OK',
        int $status = 200,
    ): JsonResponse {
        return response()->json([
            'success' => true,
            'data' => $data,
            'message' => $message,
            'timestamp' => now()->toIso8601String(),
        ], $status);
    }

    /**
     * Build a standardized JSON error response.
     */
    public static function error(
        string $message,
        int $status = 400,
        mixed $data = null,
    ): JsonResponse {
        return response()->json([
            'success' => false,
            'data' => $data,
            'message' => $message,
            'timestamp' => now()->toIso8601String(),
        ], $status);
    }
}
