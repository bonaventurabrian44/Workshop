<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceDetail extends Model
{
    protected $fillable = [
        'invoice_id', 'product_id', 'price', 'quantity', 'subtotal'
    ];

    public function product()
    {
        return $this->belongsTo(Produk::class, 'product_id', 'id_produk');
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
