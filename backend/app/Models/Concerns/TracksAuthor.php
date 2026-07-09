<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Auth;

/**
 * Auto-populates created_by / updated_by from the authenticated user.
 */
trait TracksAuthor
{
    public static function bootTracksAuthor(): void
    {
        static::creating(function ($model) {
            $id = Auth::id();
            if ($id !== null) {
                $model->created_by ??= $id;
                $model->updated_by ??= $id;
            }
        });

        static::updating(function ($model) {
            $id = Auth::id();
            if ($id !== null) {
                $model->updated_by = $id;
            }
        });
    }
}
