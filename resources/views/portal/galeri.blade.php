@extends('layouts.portal')
@section('judul', 'Galeri')

@section('isi')
<h1 class="judul-bagian">Galeri</h1>
<form class="row g-2 mb-4" method="get">
    <div class="col-md-4">
        <select class="form-select form-select-lg" name="kecamatan" aria-label="Kecamatan">
            <option value="">Semua kecamatan</option>
            @foreach ($kecamatan as $k)
                <option value="{{ $k->slug }}" @selected(($saring['kecamatan'] ?? '') === $k->slug)>{{ $k->nama }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-auto d-grid"><button class="btn btn-lensa btn-lg">Tampilkan</button></div>
</form>
<div class="row g-3">
    @forelse ($daftar as $foto)
        <div class="col-sm-6 col-lg-4">
            <figure class="card h-100 mb-0">
                <img class="card-img-top foto-galeri" src="{{ asset('storage/'.$foto->foto) }}" alt="{{ $foto->judul }}">
                <figcaption class="card-body">
                    <div class="fw-semibold">{{ $foto->judul }}</div>
                    @if ($foto->kecamatan)<div class="label-berita">Kec. {{ $foto->kecamatan->nama }}</div>@endif
                    <div class="text-secondary">{{ $foto->keterangan }}</div>
                </figcaption>
            </figure>
        </div>
    @empty
        <p class="text-secondary">Belum ada foto.</p>
    @endforelse
</div>
<div class="mt-4">{{ $daftar->links() }}</div>
@endsection
