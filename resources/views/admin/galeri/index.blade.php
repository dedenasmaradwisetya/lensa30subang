@extends('layouts.admin')
@section('judul', 'Galeri')

@section('isi')
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <h1 class="h3 mb-0">Kelola Galeri</h1>
    <a class="btn btn-lensa" href="{{ route('admin.galeri.create') }}">+ Tambah Foto</a>
</div>
<form class="row g-2 mb-3" method="get">
    <div class="col-md-5"><input class="form-control" name="q" value="{{ $q }}" placeholder="Cari judul foto..." aria-label="Cari"></div>
    <div class="col-md-auto d-grid"><button class="btn btn-outline-success">Cari</button></div>
</form>
<div class="row g-3">
    @forelse ($daftar as $foto)
        <div class="col-sm-6 col-lg-3">
            <div class="card h-100">
                <img class="card-img-top foto-galeri" src="{{ asset('storage/'.$foto->foto) }}" alt="{{ $foto->judul }}">
                <div class="card-body">
                    <div class="fw-semibold">{{ $foto->judul }}</div>
                    <div class="small text-secondary mb-2">{{ $foto->kecamatan?->nama }}</div>
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.galeri.edit', $foto) }}">Ubah</a>
                    <form class="d-inline" method="post" action="{{ route('admin.galeri.destroy', $foto) }}" onsubmit="return confirm('Hapus foto ini?')">
                        @csrf @method('delete')
                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <p class="text-secondary">Belum ada foto.</p>
    @endforelse
</div>
<div class="mt-3">{{ $daftar->links() }}</div>
@endsection
