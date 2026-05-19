<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

trait HasUmkmScope
{
    /**
     * Local scope to filter by UMKM manually.
     */
    public function scopeForUmkm(Builder $query): Builder
    {
        $user = Auth::guard('web')->user();

        if ($user && $user->type === 'umkm') {
            return $query->where($query->getModel()->getTable() . '.umkm_id', $user->umkm_id);
        }

        return $query;
    }
}
