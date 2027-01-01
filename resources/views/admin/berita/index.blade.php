@extends('layouts.admin')
@section('judul', 'Kelola Berita')

@section('isi')
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <h1 class="h3 mb-0">Kelola Berita</h1>
    <a class="btn btn-lensa" href="{{ route('admin.berita.create') }}">+ Tambah Berita</a>
</div>
<form class="row g-2 mb-3" method="get">
    <div class="col-md"><input class="form-control" name="q" value="{{ $saring['q'] ?? '' }}" placeholder="Cari judul atau isi..." aria-label="Cari"></div>
    <div class="col-md-3">
        <select class="form-select" name="kecamatan" aria-label="Kecamatan">
            <option value="">Semua kecamatan</option>
            @foreach ($kecamatan as $k)
                <option value="{{ $k->slug }}" @selected(($saring['kecamatan'] ?? '') === $k->slug)>{{ $k->nama }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <select class="form-select" name="status" aria-label="Status">
            <option value="">Semua status</option>
            <option value="terbit" @selected(($saring['status'] ?? '') === 'terbit')>Terbit</option>
            <option value="draf" @selected(($saring['status'] ?? '') === 'draf')>Draf</option>
        </select>
    </div>
    <div class="col-md-auto d-grid"><button class="btn btn-outline-success">Cari</button></div>
</form>
<div class="table-responsive bg-white rounded border">
    <table class="table align-middle mb-0">
        <thead><tr><th>Judul</th><th>Kecamatan</th><th>Kategori</th><th>Penulis</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse ($daftar as $item)
            <tr>
                <td><a href="{{ route('berita.detail', $item) }}">{{ $item->judul }}</a></td>
                <td>{{ $item->kecamatan->nama }}</td>
                <td>{{ $item->kategori->nama }}</td>
                <td>{{ $item->penulis->name }}</td>
                <td><span @class(['badge', 'text-bg-success' => $item->status === 'terbit', 'text-bg-secondary' => $item->status === 'draf'])>{{ ucfirst($item->status) }}</span></td>
                <td class="text-nowrap">
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.berita.edit', $item) }}">Ubah</a>
                    <form class="d-inline" method="post" action="{{ route('admin.berita.destroy', $item) }}" onsubmit="return confirm('Hapus berita ini?')">
                        @csrf @method('delete')
                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-secondary">Belum ada berita.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $daftar->links() }}</div>
@endsection
