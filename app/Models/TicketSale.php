<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketSale extends Model
{
    protected $fillable = [
        'code',
        'user_id',
        'transaction_date',
        'subtotal',
        'tax_rates',
        'tax_amount',
        'total',
        'payment_amount',
        'return_amount',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(TicketSaleItem::class);
    }
}
