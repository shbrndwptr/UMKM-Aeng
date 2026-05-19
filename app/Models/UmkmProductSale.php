<?php

namespace App\Models;

use App\Traits\HasUmkmScope;
use Illuminate\Database\Eloquent\Model;

class UmkmProductSale extends Model
{
    use HasUmkmScope;

    protected $fillable = [
        'code',
        'umkm_user_id',
        'transaction_date',
        'subtotal',
        'tax_rates',
        'tax_amount',
        'total',
        'payment_amount',
        'return_amount',
        'status',
        'customer_name',
        'umkm_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'umkm_user_id');
    }

    public function items()
    {
        return $this->hasMany(UmkmProductSaleItem::class);
    }

    public function umkm()
    {
        return $this->belongsTo(Umkm::class);
    }
}
