<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TblProduk extends Model
{
    protected $table = 'tblproduk';
    protected $primaryKey = 'id_produk';
    public $timestamps = true;

    protected $fillable = [
        'nama_produk','harga','jenis_kayu','deskripsi','gambar'
    ];
}

