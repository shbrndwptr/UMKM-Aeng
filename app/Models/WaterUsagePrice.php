<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaterUsagePrice extends Model
{
    protected $fillable = [
        'volume',
        'unit_id',
        'price',
        'description',
    ];

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }
}
