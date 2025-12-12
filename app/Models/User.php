<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Notifications\CustomVerifyEmail;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    // Nama tabel
    protected $table = 'users';

    // Primary key
    protected $primaryKey = 'id';

    // Karena tabel punya 'created_at' tapi TIDAK punya 'updated_at'
    public $timestamps = true;

    const CREATED_AT = 'created_at';
    const UPDATED_AT = null; // tidak ada di tabel

    // Kolom yang boleh diisi mass-assignment
    protected $fillable = [
        'fullname',
        'username',
        'email',
        'password',
        'role',
        'google_id',
    ];

    // Password disembunyikan dari output JSON
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Casting kolom
    protected function casts(): array
    {
        return [
            // Laravel otomatis hash password saat diset
            'password' => 'hashed',
            'created_at' => 'datetime'
        ];
    }

    public function sendEmailVerificationNotification()
    {
        $this->notify(new CustomVerifyEmail);
    }

    public function cart()
    {
        return $this->hasOne(Cart::class);
    }

}