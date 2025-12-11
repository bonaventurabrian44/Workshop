<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function showRegisterForm()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        // VALIDASI INPUT MANUAL REGISTER
        $request->validate([
            'fullname' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users', // wajib diisi
            'email'    => 'required|email|max:255|unique:users',

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/[a-z]/',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
                'regex:/[@$!%*#?&]/',
            ],
        ], [
            'username.required'   => 'Username wajib diisi.',
            'username.unique'     => 'Username sudah digunakan.',
            'email.unique'        => 'Email sudah terdaftar.',
            'password.min'        => 'Password minimal 8 karakter.',
            'password.confirmed'  => 'Konfirmasi password tidak cocok.',
            'password.regex'      => 'Password harus mengandung huruf kecil, huruf besar, angka, dan simbol.',
        ]);

        // SIMPAN USER BARU
        $user = User::create([
            'fullname' => $request->fullname,
            'username' => $request->username, // user isi sendiri
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'user',
        ]);

        $user->sendEmailVerificationNotification();

        // LOGIN OTOMATIS SETELAH REGISTER
        Auth::login($user);

        // Setelah create user dan Auth::login()
        return redirect()->route('verification.notice')
            ->with('success', 'Silakan cek email Anda untuk verifikasi.');
    //     ->with('success', 'Registrasi berhasil!');
    // }

        }
}