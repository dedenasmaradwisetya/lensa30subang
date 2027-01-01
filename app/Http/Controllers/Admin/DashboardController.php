<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Kecamatan;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();
        // Penulis hanya melihat angka dari beritanya sendiri
        $berita = fn () => Berita::when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id));

        $angka = [
            'Berita terbit' => $berita()->where('status', 'terbit')->count(),
            'Draf' => $berita()->where('status', 'draf')->count(),
        ];
        if ($user->isAdmin()) {
            $angka += [
                'Foto galeri' => Galeri::count(),
                'Pengguna' => User::count(),
            ];
        }

        return view('admin.dashboard', [
            'angka' => $angka,
            'draf' => $berita()->with('kecamatan', 'penulis')->where('status', 'draf')->latest('id')->take(5)->get(),
            'kosong' => $user->isAdmin()
                ? Kecamatan::whereDoesntHave('berita', fn ($q) => $q->where('status', 'terbit'))->orderBy('nama')->pluck('nama')
                : collect(),
        ]);
    }
}
