<?php

namespace App\Models\Scopes;

use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

/**
 * Global scope applied to every campus-owned model. Restricts queries to the
 * authenticated user's tenant (campus or, for institution admins, all campuses
 * of their institution). Super admins are never scoped here.
 */
class TenantScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        if (! app()->bound(TenantContext::class)) {
            return;
        }

        /** @var TenantContext $ctx */
        $ctx = app(TenantContext::class);
        if (! $ctx->isResolved()) {
            return;
        }

        $table = $model->getTable();

        if ($ctx->scopesToCampus()) {
            $builder->where("{$table}.campus_id", $ctx->campusId());
        } elseif ($ctx->scopesToInstitution()) {
            $ids = $ctx->institutionCampusIds() ?? [];
            $builder->whereIn("{$table}.campus_id", $ids ?: [0]);
        }
    }
}
