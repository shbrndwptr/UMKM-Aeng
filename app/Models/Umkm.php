<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Umkm extends Model
{
    protected $fillable = [
        'code',
        'name',
        'image',
        'description',
        'status',
    ];

    public function users()
    {
        return $this->hasMany(UmkmUser::class);
    }

    public function products()
    {
        return $this->hasMany(UmkmProduct::class);
    }

    public function waterUsages()
    {
        return $this->hasMany(WaterUsage::class);
    }
}
