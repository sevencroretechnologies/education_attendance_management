<?php

namespace App\Models\Concerns;

use App\Models\Campus;
use App\Models\Scopes\TenantScope;
use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Applies the tenant global scope and auto-fills campus_id from the current
 * tenant context on creation for campus-owned models.
 */
trait BelongsToCampus
{
    public static function bootBelongsToCampus(): void
    {
        static::addGlobalScope(new TenantScope);

        static::creating(function ($model) {
            if (! empty($model->campus_id)) {
                return;
            }
            if (app()->bound(TenantContext::class)) {
                /** @var TenantContext $ctx */
                $ctx = app(TenantContext::class);
                if ($ctx->campusId() !== null) {
                    $model->campus_id = $ctx->campusId();
                }
            }
        });
    }

    public function campus(): BelongsTo
    {
        return $this->belongsTo(Campus::class);
    }
}
