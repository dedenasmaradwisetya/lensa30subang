<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class LupaSandiController extends Controller
{
    // Mengirim tautan ganti kata sandi ke email
    public function kirim(Request $request)
    {
        Password::sendResetLink($request->validate(['email' => 'required|email']));

        // Pesannya selalu sama supaya orang lain tidak bisa menebak email yang terdaftar
        return back()->with('sukses', 'Jika email itu terdaftar, tautan ganti kata sandi sudah dikirim. Berlaku 60 menit.');
    }

    public function form(Request $request, string $token)
    {
        return view('auth.reset-sandi', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function simpan(Request $request)
    {
        $data = $request->validate([
            'token' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $hasil = Password::reset($data, function (User $user, string $password) {
            $user->password = $password;
            $user->setRememberToken(Str::random(60));
            $user->save();
        });

        if ($hasil !== Password::PASSWORD_RESET) {
            return back()->withErrors(['email' => 'Tautan tidak berlaku atau email salah. Minta tautan baru.'])->onlyInput('email');
        }

        return redirect()->route('login')->with('sukses', 'Kata sandi berhasil diganti. Silakan masuk.');
    }
}
