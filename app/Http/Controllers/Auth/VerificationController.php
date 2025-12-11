<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    // Halaman notice: user diminta verifikasi email
    public function notice()
    {
        return view('auth.verify-email');
    }

    // Ketika user klik link verifikasi dari email
    public function verify(EmailVerificationRequest $request)
    {
        $request->fulfill(); // menandai email sebagai verified

        return redirect()->route('index.page')->with('success', 'Email berhasil diverifikasi!');
    }

    // Tombol untuk kirim ulang email verifikasi
    public function resend(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('index.page');
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('message', 'Link verifikasi telah dikirim! Tunggu 60 detik untuk megirim kembali.');
    }
}
