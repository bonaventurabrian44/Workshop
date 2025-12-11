<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    protected $table = 'product_images';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'product_id',
        'image_path'
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'product_id', 'id_produk');
    }
}
