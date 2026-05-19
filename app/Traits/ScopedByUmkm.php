<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

trait ScopedByUmkm
{
    public static function bootScopedByUmkm()
    {
        static::addGlobalScope('umkm', function (Builder $builder) {
            if (!Auth::check()) return;

            $user = Auth::user();

            // Kalau admin, skip filter
            if ($user->type === 'admin') {
                return;
            }

            // Kalau umkm, filter by umkm_id
            $model = new static;
            $umkmColumn = property_exists($model, 'umkmColumn') ? $model->umkmColumn : 'umkm_id';

            $builder->where($model->getTable() . '.' . $umkmColumn, $user->umkm_id);
        });
    }
}
