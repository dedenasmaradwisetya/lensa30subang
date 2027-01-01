<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class PenggunaController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->validate(['q' => 'nullable|string|max:100'])['q'] ?? null;

        return view('admin.pengguna', [
            'daftar' => User::withCount('berita')
                ->when($q, fn ($query) => $query->where(fn ($w) => $w
                    ->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")))
                ->orderBy('name')->paginate(10)->withQueryString(),
            'q' => $q,
        ]);
    }

    public function update(Request $request, User $pengguna)
    {
        abort_if($pengguna->is($request->user()), 403, 'Anda tidak bisa mengubah peran sendiri.');
        $pengguna->role = $request->validate(['role' => 'required|in:admin,penulis'])['role'];
        $pengguna->save();

        return back()->with('sukses', 'Peran pengguna diubah.');
    }

    public function destroy(Request $request, User $pengguna)
    {
        abort_if($pengguna->is($request->user()), 403, 'Anda tidak bisa menghapus akun sendiri.');
        // Hapus satu per satu supaya file fotonya ikut terhapus
        $pengguna->berita->each->delete();
        $pengguna->delete();

        return back()->with('sukses', 'Pengguna dihapus.');
    }
}
