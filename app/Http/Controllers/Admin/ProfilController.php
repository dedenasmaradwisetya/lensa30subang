<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    public function edit(Request $request)
    {
        return view('admin.profil', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $request->merge(['no_hp' => User::rapikanHp($request->input('no_hp'))]);
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'no_hp' => ['nullable', 'regex:/^08\d{8,11}$/', Rule::unique('users')->ignore($user)],
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        unset($data['foto']);

        $lama = $user->foto;
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto/profil', 'public');
        }
        $user->update($data);

        if ($lama && $lama !== $user->foto) {
            Storage::disk('public')->delete($lama);
        }

        return back()->with('sukses', 'Profil disimpan.');
    }

    public function destroy(Request $request)
    {
        $request->validate(['password_hapus' => 'required|current_password']);
        $user = $request->user();

        // Web harus selalu punya minimal satu admin
        if ($user->isAdmin() && User::where('role', 'admin')->count() === 1) {
            return back()->with('gagal', 'Anda satu-satunya admin. Jadikan pengguna lain admin dulu sebelum menghapus akun ini.');
        }

        Auth::logout();
        $user->delete();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('sukses', 'Akun Anda sudah dihapus.');
    }
}
