<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    public function products()
    {
        return $this->belongsToMany(Produk::class, 'category_product', 'category_id', 'product_id');
    }

}
