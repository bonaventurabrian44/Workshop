<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Laravel\Socialite\Facades\Socialite;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required',   // bisa email atau username
            'password' => 'required',
        ]);

        // Login pakai username atau email
        $user = User::where('username', $request->login)
            ->orWhere('email', $request->login)
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'loginError' => 'Email/Username atau password salah!'
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return $user->role === 'admin'
                ? redirect()->route('admin.page')
                : redirect()->route('index.page');
    }

    // GOOGLE LOGIN
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request)
{
    try {
        $googleUser = Socialite::driver('google')->user();
    } catch (\Exception $e) {
        return redirect()->route('login.page')
            ->withErrors(['loginError' => 'Google login gagal']);
    }

    // Cek apakah email sudah ada
    $user = User::where('email', $googleUser->getEmail())->first();

    if (!$user) {

        // --- AUTO GENERATE USERNAME ---
        $baseUsername = strtolower(strtok($googleUser->getEmail(), '@'));
        $username = $baseUsername;
        $counter = 1;

        while (User::where('username', $username)->exists()) {
            $username = $baseUsername . '_' . $counter;
            $counter++;
        }

        // Buat user baru, statusnya BELUM VERIFIED
        $user = User::create([
            'fullname'  => $googleUser->getName(),
            'username'  => $username,
            'email'     => $googleUser->getEmail(),
            'password'  => Hash::make(uniqid()), 
            'role'      => 'user',
            'google_id' => $googleUser->getId(),
            'email_verified_at' => null, // wajib null!
        ]);

        // Kirim email verifikasi
        $user->sendEmailVerificationNotification();
    }

    // Login user
    Auth::login($user);
    $request->session()->regenerate();

    // Jika belum verifikasi → ke halaman verifikasi
    if (!$user->hasVerifiedEmail()) {
        return redirect()->route('verification.notice');
    }

    return $user->role === 'admin'
            ? redirect()->route('admin.page')
            : redirect()->route('index.page');
}


    // LOGOUT
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login.page');
    }
}
