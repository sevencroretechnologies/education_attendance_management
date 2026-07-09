<?php

namespace App\Support;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Builds the standardized API response envelope used across the whole API.
 */
class ApiResponse
{
    public static function success(mixed $data = null, string $message = 'Operation completed successfully.', int $status = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => self::normalize($data),
        ], $status);
    }

    public static function paginated(LengthAwarePaginator $paginator, ?callable $mapper = null, string $message = 'Data retrieved successfully.'): JsonResponse
    {
        $items = $paginator->getCollection();
        if ($mapper !== null) {
            $items = $items->map($mapper);
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => [
                'items' => self::normalize($items),
                'meta' => [
                    'current_page' => $paginator->currentPage(),
                    'per_page' => $paginator->perPage(),
                    'total' => $paginator->total(),
                    'last_page' => $paginator->lastPage(),
                ],
            ],
        ]);
    }

    public static function error(string $message = 'Something went wrong.', int $status = 400, mixed $errors = null): JsonResponse
    {
        $payload = ['success' => false, 'message' => $message];
        if ($errors !== null) {
            $payload['errors'] = $errors;
        }

        return response()->json($payload, $status);
    }

    public static function validation(array $errors, string $message = 'Validation failed.'): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
        ], 422);
    }

    private static function normalize(mixed $data): mixed
    {
        if ($data instanceof JsonResource || $data instanceof ResourceCollection) {
            return $data->resolve();
        }
        if ($data instanceof Arrayable) {
            return $data->toArray();
        }

        return $data;
    }
}
