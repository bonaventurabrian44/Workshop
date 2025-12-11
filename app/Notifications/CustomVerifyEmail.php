<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail as VerifyEmailBase;
use Illuminate\Notifications\Messages\MailMessage;

class CustomVerifyEmail extends VerifyEmailBase
{
    /**
     * Build the mail representation of the message.
     */
    public function toMail($notifiable)
    {
        // Link verifikasi
        $verificationUrl = $this->verificationUrl($notifiable);

        return (new MailMessage)
            ->subject('Verifikasi Email Anda - FurnitureApik')
            ->greeting('Halo, ' . $notifiable->fullname . '!')
            ->line('Terima kasih telah mendaftar di FurnitureApik.')
            ->line('Klik tombol di bawah ini untuk memverifikasi email Anda.')
            ->action('Verifikasi Email', $verificationUrl)
            ->line('Jika Anda tidak membuat akun ini, abaikan email ini.');
    }
}
