<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Kecamatan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

// Satu controller untuk Kategori dan Kecamatan karena bentuk datanya sama
class ReferensiController extends Controller
{
    private const MODEL = ['kategori' => Kategori::class, 'kecamatan' => Kecamatan::class];

    public function index(Request $request, string $jenis)
    {
        $q = $request->validate(['q' => 'nullable|string|max:60'])['q'] ?? null;

        return view('admin.referensi', [
            'daftar' => self::MODEL[$jenis]::withCount('berita')
                ->when($q, fn ($query) => $query->where('nama', 'like', "%{$q}%"))
                ->orderBy('nama')->get(),
            'jenis' => $jenis,
            'q' => $q,
        ]);
    }

    public function store(Request $request, string $jenis)
    {
        self::MODEL[$jenis]::create($this->data($request, $jenis));

        return back()->with('sukses', ucfirst($jenis).' ditambahkan.');
    }

    public function update(Request $request, string $jenis, int $id)
    {
        self::MODEL[$jenis]::findOrFail($id)->update($this->data($request, $jenis, $id));

        return back()->with('sukses', ucfirst($jenis).' diperbarui.');
    }

    public function destroy(string $jenis, int $id)
    {
        $item = self::MODEL[$jenis]::findOrFail($id);

        if ($item->berita()->exists()) {
            return back()->with('gagal', 'Tidak bisa dihapus karena masih dipakai berita.');
        }
        $item->delete();

        return back()->with('sukses', ucfirst($jenis).' dihapus.');
    }

    private function data(Request $request, string $jenis, ?int $id = null): array
    {
        $data = $request->validate(['nama' => "required|string|max:60|unique:{$jenis},nama,".($id ?? 'NULL')]);
        $data['slug'] = Str::slug($data['nama']);

        return $data;
    }
}
