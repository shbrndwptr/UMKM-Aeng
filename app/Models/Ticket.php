<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'code',
        'name',
        'price',
        'unit_id',
        'description',
        'tax_included',
        'status',
    ];
    
    protected $appends = ['formatted_price'];

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function saleItems()
    {
        return $this->hasMany(TicketSaleItem::class);
    }

    public function getFormattedPriceAttribute()
    {
        return formatRupiah($this->price);
    }
}
