<?php

namespace App\Http\Middleware;

use App\Support\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Usage: ->middleware('role:campus_admin,faculty')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if ($user === null) {
            return ApiResponse::error('Unauthenticated.', 401);
        }

        if ($roles !== [] && ! in_array($user->role->value, $roles, true)) {
            return ApiResponse::error('You do not have permission to access this resource.', 403);
        }

        return $next($request);
    }
}
