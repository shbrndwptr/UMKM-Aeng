<?php

namespace App\Models;

use App\Traits\HasUmkmScope;
use Illuminate\Database\Eloquent\Model;

class WaterUsage extends Model
{
    use HasUmkmScope;

    protected $fillable = [
        'user_id',
        'umkm_id',
        'usage_volume',
        'unit_id',
        'price',
        'subtotal',
        'tax_rates',
        'tax_amount',
        'total',
        'bill_date',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function umkm()
    {
        return $this->belongsTo(Umkm::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }
}
