<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@apik.com'], // Cek apakah admin sudah ada
            [
                'fullname' => 'Admin Furniture Apik',
                'username' => 'admin_apik',
                'email'    => '',
                'password' => Hash::make('admin123'), // password admin
                'role'     => 'admin',
                'google_id'=> null,
            ]
        );
    }
}
