<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'tblproduk';
    protected $primaryKey = 'id_produk';
    public $timestamps = true;

    protected $fillable = [
        'nama_produk',
        'kategori',
        'deskripsi',
        'harga',
        'gambar',
        'jenis_kayu'
    ];

    public $incrementing = true;
    protected $keyType = 'int';

    // Relasi ke tabel gambar
    public function images()
    {
        return $this->hasMany(ProductImage::class, 'product_id', 'id_produk');
    }

    // Relasi ke tabel category
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_product', 'product_id', 'category_id');
    }


}
