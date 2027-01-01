<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Kategori;
use App\Models\Kecamatan;
use Illuminate\Http\Request;

class PortalController extends Controller
{
    public function beranda(Request $request)
    {
        $saring = $request->validate([
            'q' => 'nullable|string|max:100',
            'kategori' => 'nullable|string|max:80',
            'kecamatan' => 'nullable|string|max:80',
        ]);

        return view('portal.beranda', [
            'daftar' => Berita::terbit()->saring($saring)->with('kategori', 'kecamatan')
                ->latest('tanggal')->latest('id')->paginate(9)->withQueryString(),
            'kategori' => Kategori::orderBy('nama')->get(),
            'kecamatan' => Kecamatan::orderBy('nama')->get(),
            'galeri' => Galeri::latest('id')->take(4)->get(),
            'saring' => $saring,
        ]);
    }

    public function detail(Request $request, Berita $berita)
    {
        // Draf hanya bisa dilihat admin atau penulisnya
        $user = $request->user();
        abort_unless($berita->status === 'terbit' || $user?->isAdmin() || $user?->id === $berita->user_id, 404);

        return view('portal.detail', ['berita' => $berita->load('kategori', 'kecamatan', 'penulis')]);
    }

    public function galeri(Request $request)
    {
        $saring = $request->validate(['kecamatan' => 'nullable|string|max:80']);

        return view('portal.galeri', [
            'daftar' => Galeri::with('kecamatan')
                ->when($saring['kecamatan'] ?? null, fn ($q, $slug) => $q->whereRelation('kecamatan', 'slug', $slug))
                ->latest('id')->paginate(12)->withQueryString(),
            'kecamatan' => Kecamatan::orderBy('nama')->get(),
            'saring' => $saring,
        ]);
    }
}
