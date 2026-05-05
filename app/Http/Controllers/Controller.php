<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;

abstract class Controller
{
    use AuthorizesRequests;

    protected function deleted(string $message = 'Resource deleted successfully.'): JsonResponse
    {
        return response()->json([
            'status' => true,
            'message' => $message,
            'data' => null,
        ]);
    }
}
