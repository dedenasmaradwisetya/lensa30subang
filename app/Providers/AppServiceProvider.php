<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Nomor halaman memakai tampilan Bootstrap 5
        Paginator::useBootstrapFive();

        // Isi email lupa kata sandi dalam bahasa Indonesia
        ResetPassword::toMailUsing(fn ($user, string $token) => (new MailMessage)
            ->subject('Ganti kata sandi Lensa 30 Subang')
            ->greeting("Halo, {$user->name}")
            ->line('Kami menerima permintaan ganti kata sandi untuk akun Anda.')
            ->action('Ganti kata sandi', route('password.reset', ['token' => $token, 'email' => $user->email]))
            ->line('Tautan ini berlaku 60 menit. Abaikan email ini jika Anda tidak memintanya.')
            ->salutation('Lensa 30 Subang'));
    }
}
