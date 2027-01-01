<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Kategori;
use App\Models\Kecamatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BeritaController extends Controller
{
    public function index(Request $request)
    {
        $saring = $request->validate([
            'q' => 'nullable|string|max:100',
            'kecamatan' => 'nullable|string|max:80',
            'status' => 'nullable|in:draf,terbit',
        ]);
        $user = $request->user();

        return view('admin.berita.index', [
            'daftar' => Berita::with('kecamatan', 'kategori', 'penulis')
                ->when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
                ->saring($saring)->latest('id')->paginate(10)->withQueryString(),
            'kecamatan' => Kecamatan::orderBy('nama')->get(),
            'saring' => $saring,
        ]);
    }

    public function create(Request $request)
    {
        // Pilihan awal status: admin langsung terbit, penulis selalu draf
        return $this->form(new Berita(['tanggal' => now(), 'status' => $request->user()->isAdmin() ? 'terbit' : 'draf']));
    }

    public function store(Request $request)
    {
        $berita = new Berita($this->data($request));
        $berita->user_id = $request->user()->id;
        $berita->save();

        return redirect()->route('admin.berita.index')->with('sukses', $this->pesan($request));
    }

    public function edit(Request $request, Berita $berita)
    {
        $this->pastikanBoleh($request, $berita);

        return $this->form($berita);
    }

    public function update(Request $request, Berita $berita)
    {
        $this->pastikanBoleh($request, $berita);
        $lama = $berita->foto;
        $berita->update($this->data($request));

        if ($lama && $lama !== $berita->foto) {
            Storage::disk('public')->delete($lama);
        }

        return redirect()->route('admin.berita.index')->with('sukses', $this->pesan($request));
    }

    public function destroy(Request $request, Berita $berita)
    {
        $this->pastikanBoleh($request, $berita);
        $berita->delete();

        return back()->with('sukses', 'Berita dihapus.');
    }

    private function form(Berita $berita)
    {
        return view('admin.berita.form', [
            'berita' => $berita,
            'kategori' => Kategori::orderBy('nama')->get(),
            'kecamatan' => Kecamatan::orderBy('nama')->get(),
        ]);
    }

    // Penulis hanya boleh mengubah atau menghapus beritanya sendiri
    private function pastikanBoleh(Request $request, Berita $berita): void
    {
        abort_unless($request->user()->isAdmin() || $berita->user_id === $request->user()->id, 403);
    }

    private function data(Request $request): array
    {
        $data = $request->validate([
            'judul' => 'required|string|max:150',
            'isi' => 'required|string|max:10000',
            'kategori_id' => 'required|exists:kategori,id',
            'kecamatan_id' => 'required|exists:kecamatan,id',
            'tanggal' => 'required|date',
            'sumber' => 'nullable|string|max:200',
            'status' => 'nullable|in:draf,terbit',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Hanya admin yang boleh menerbitkan. Berita penulis selalu menjadi draf.
        $data['status'] = $request->user()->isAdmin() ? ($data['status'] ?? 'draf') : 'draf';

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto/berita', 'public');
        } else {
            unset($data['foto']);
        }

        return $data;
    }

    private function pesan(Request $request): string
    {
        return $request->user()->isAdmin() ? 'Berita disimpan.' : 'Berita disimpan sebagai draf. Menunggu diterbitkan admin.';
    }
}
