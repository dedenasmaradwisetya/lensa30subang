<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function masuk(Request $request)
    {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required|string']);

        if (! Auth::attempt($data, $request->boolean('ingat'))) {
            return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
        }
        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function daftar(Request $request)
    {
        $request->merge(['no_hp' => User::rapikanHp($request->input('no_hp'))]);
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:users',
            'no_hp' => ['required', 'regex:/^08\d{8,11}$/', 'unique:users'],
            'password' => 'required|string|min:8|confirmed',
        ]);

        Auth::login(User::create($data));
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard')->with('sukses', 'Pendaftaran berhasil. Anda masuk sebagai penulis.');
    }

    public function gantiKataSandi(Request $request)
    {
        $data = $request->validate([
            'password_lama' => 'required|current_password',
            'password' => 'required|string|min:8|confirmed|different:password_lama',
        ]);

        // Kata sandi otomatis di-hash oleh model User
        $request->user()->update(['password' => $data['password']]);
        $request->session()->regenerate();

        return back()->with('sukses', 'Kata sandi berhasil diganti.');
    }

    public function keluar(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda');
    }
}
