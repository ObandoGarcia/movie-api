<?php

namespace App\Traits;

trait ApiResponse
{
    protected function successResponse(mixed $data, string $message = "", int $statusCode = 200) : JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data
        ], $statusCode);
    }

    protected function errorResponse(string $message, int $statusCode, mixed $errors = null) : JsonResponse
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
            'errors' => $errors
        ], $statusCode);
    }
}