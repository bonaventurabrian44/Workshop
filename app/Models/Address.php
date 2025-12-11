<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $fillable = [
        'user_id',
        'label',
        'provinsi_id',
        'provinsi_name',
        'kabupaten_id',
        'kabupaten_name',
        'kecamatan_id',
        'kecamatan_name',
        'kelurahan_id',
        'kelurahan_name',
        'kode_pos',
        'alamat_lengkap',
        'nama_penerima',
        'no_hp',
    ];
}

