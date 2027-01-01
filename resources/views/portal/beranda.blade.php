@extends('layouts.portal')

@section('isi')
<form class="row g-2 mb-3" method="get" action="{{ route('beranda') }}">
    <div class="col-md"><input class="form-control" name="q" value="{{ $saring['q'] ?? '' }}" placeholder="Cari berita..." aria-label="Cari berita"></div>
    <div class="col-md-3">
        <select class="form-select" name="kategori" aria-label="Kategori">
            <option value="">Semua kategori</option>
            @foreach ($kategori as $k)
                <option value="{{ $k->slug }}" @selected(($saring['kategori'] ?? '') === $k->slug)>{{ $k->nama }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <select class="form-select" name="kecamatan" aria-label="Kecamatan">
            <option value="">Semua kecamatan</option>
            @foreach ($kecamatan as $k)
                <option value="{{ $k->slug }}" @selected(($saring['kecamatan'] ?? '') === $k->slug)>{{ $k->nama }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-auto d-grid"><button class="btn btn-lensa">Cari</button></div>
</form>

<details class="mb-4" @if (! empty($saring['kecamatan'])) open @endif>
    <summary class="fw-semibold">Pilih Kecamatan ({{ $kecamatan->count() }})</summary>
    <div class="d-flex flex-wrap gap-2 mt-2">
        @foreach ($kecamatan as $k)
            <a @class(['btn btn-sm rounded-pill', 'btn-lensa' => ($saring['kecamatan'] ?? '') === $k->slug, 'btn-outline-success' => ($saring['kecamatan'] ?? '') !== $k->slug])
               href="{{ route('beranda', ['kecamatan' => $k->slug]) }}">{{ $k->nama }}</a>
        @endforeach
    </div>
</details>

<h1 class="h3 mb-3">{{ array_filter($saring) ? 'Hasil pencarian' : 'Berita Terbaru' }}</h1>
<div class="row g-4">
    @forelse ($daftar as $item)
        @include('partials.kartu')
    @empty
        <p class="text-secondary">Belum ada berita yang cocok. <a href="{{ route('beranda') }}">Tampilkan semua</a></p>
    @endforelse
</div>
<div class="mt-4">{{ $daftar->links() }}</div>

@if ($galeri->isNotEmpty())
    <div class="d-flex justify-content-between align-items-center mt-5 mb-3">
        <h2 class="h4 mb-0">Galeri</h2>
        <a href="{{ route('galeri') }}">Lihat semua</a>
    </div>
    <div class="row g-3">
        @foreach ($galeri as $foto)
            <div class="col-6 col-md-3"><img class="foto-galeri" src="{{ asset('storage/'.$foto->foto) }}" alt="{{ $foto->judul }}"></div>
        @endforeach
    </div>
@endif
@endsection
