<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UmkmProductSaleItem extends Model
{
    protected $fillable = [
        'umkm_product_id',
        'price',
        'quantity',
        'total',
        'umkm_product_sale_id',
        'note'
    ];

    public function umkmProduct()
    {
        return $this->belongsTo(UmkmProduct::class);
    }
}
