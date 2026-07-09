<?php

namespace App\Http\Middleware;

use App\Enums\Role;
use App\Support\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Blocks users whose own account, institution, or campus has been deactivated.
 */
class EnsureActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null) {
            return ApiResponse::error('Unauthenticated.', 401);
        }

        if (! $user->status) {
            return ApiResponse::error('Your account has been deactivated.', 403);
        }

        if ($user->role !== Role::SuperAdmin) {
            $institution = $user->institution;
            if ($institution !== null && ! $institution->status) {
                return ApiResponse::error('Your institution has been deactivated.', 403);
            }

            $campus = $user->campus;
            if ($campus !== null && ! $campus->status) {
                return ApiResponse::error('Your campus has been deactivated.', 403);
            }
        }

        return $next($request);
    }
}
