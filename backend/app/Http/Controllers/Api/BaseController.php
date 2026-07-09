<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

abstract class BaseController extends Controller
{
    protected function ok(mixed $data = null, string $message = 'Operation completed successfully.', int $status = 200): JsonResponse
    {
        return ApiResponse::success($data, $message, $status);
    }

    protected function fail(string $message = 'Something went wrong.', int $status = 400): JsonResponse
    {
        return ApiResponse::error($message, $status);
    }
}
