<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'user_id', 'address_id', 'order_number', 'total_amount',
        'status', 'payment_method', 'payment_token', 'payment_url',
        'shipping_tracking'
    ];

    public function items()
    {
        return $this->hasMany(InvoiceDetail::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function address()
    {
        return $this->belongsTo(Address::class);
    }

    public function details()
    {
        return $this->hasMany(InvoiceDetail::class);
    }

}

