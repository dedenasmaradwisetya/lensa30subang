<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use App\Models\Kecamatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->validate(['q' => 'nullable|string|max:100'])['q'] ?? null;

        return view('admin.galeri.index', [
            'daftar' => Galeri::with('kecamatan')
                ->when($q, fn ($query) => $query->where('judul', 'like', "%{$q}%"))
                ->latest('id')->paginate(12)->withQueryString(),
            'q' => $q,
        ]);
    }

    public function create()
    {
        return $this->form(new Galeri());
    }

    public function store(Request $request)
    {
        Galeri::create($this->data($request, true));

        return redirect()->route('admin.galeri.index')->with('sukses', 'Foto ditambahkan.');
    }

    public function edit(Galeri $galeri)
    {
        return $this->form($galeri);
    }

    public function update(Request $request, Galeri $galeri)
    {
        $lama = $galeri->foto;
        $galeri->update($this->data($request, false));

        if ($lama !== $galeri->foto) {
            Storage::disk('public')->delete($lama);
        }

        return redirect()->route('admin.galeri.index')->with('sukses', 'Foto diperbarui.');
    }

    public function destroy(Galeri $galeri)
    {
        $galeri->delete();

        return back()->with('sukses', 'Foto dihapus.');
    }

    private function form(Galeri $galeri)
    {
        return view('admin.galeri.form', ['galeri' => $galeri, 'kecamatan' => Kecamatan::orderBy('nama')->get()]);
    }

    private function data(Request $request, bool $baru): array
    {
        $data = $request->validate([
            'judul' => 'required|string|max:100',
            'keterangan' => 'nullable|string|max:255',
            'kecamatan_id' => 'nullable|exists:kecamatan,id',
            'foto' => ($baru ? 'required' : 'nullable').'|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto/galeri', 'public');
        } else {
            unset($data['foto']);
        }

        return $data;
    }
}
