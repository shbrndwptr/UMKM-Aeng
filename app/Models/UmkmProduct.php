<?php

namespace App\Models;

use App\Traits\HasUmkmScope;
use Illuminate\Database\Eloquent\Model;

class UmkmProduct extends Model
{
    use HasUmkmScope;

    protected $fillable = [
        'umkm_id',
        'unit_id',
        'category_id',
        'sku',
        'name',
        'image',
        'price',
        'tax_included',
        'status',
    ];

    public function umkm()
    {
        return $this->belongsTo(Umkm::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function saleItems()
    {
        return $this->hasMany(UmkmProductSaleItem::class);
    }

    public function category()
    {
        return $this->belongsTo(ProductCategory::class);
    }
}
