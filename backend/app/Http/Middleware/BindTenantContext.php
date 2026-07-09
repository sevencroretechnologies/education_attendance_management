<?php

namespace App\Http\Middleware;

use App\Enums\Role;
use App\Support\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Resolves the tenant scope from the authenticated user and binds it into the
 * container so Eloquent global scopes can enforce data isolation.
 */
class BindTenantContext
{
    public function __construct(private TenantContext $context) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user !== null) {
            $this->context->setFromUser($user);

            if ($user->role === Role::InstitutionAdmin && $user->institution_id !== null) {
                $this->context->setInstitutionCampusIds(
                    $user->institution
                        ? $user->institution->campuses()->pluck('id')->all()
                        : []
                );
            }
        }

        return $next($request);
    }
}
