<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketSaleItem extends Model
{
    protected $fillable = [
        'ticket_sale_id',
        'ticket_id',
        'quantity',
        'price',
        'total',
    ];

    public function ticketSale()
    {
        return $this->belongsTo(TicketSale::class);
    }

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }
}
