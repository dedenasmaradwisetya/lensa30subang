@extends('layouts.portal')

@php($utama = ! array_filter($saring) && $daftar->onFirstPage() ? $daftar->first() : null)

@if ($utama)
    @section('sampul')
    <section class="sampul">
        <div class="container-fluid lebar">
            <div class="row gx-lg-5 gy-4 align-items-center">
                <div class="col-lg-5">
                    <h1 class="judul-sampul">Cerita warga dari 30 kecamatan</h1>
                    <p class="teks-sampul">Lensa 30 Subang memuat kabar dari setiap kecamatan di Kabupaten Subang, lewat foto dan tulisan.</p>
                    <a class="btn btn-lensa btn-lg" href="#berita">Baca berita</a>
                    <a class="btn btn-outline-success btn-lg" href="{{ route('peta') }}">Lihat peta</a>
                </div>
                <div class="col-lg-7">
                    <a class="berita-utama" href="{{ route('berita.detail', $utama) }}">
                        @if ($utama->foto)
                            @include('partials.bingkai', ['foto' => $utama->foto, 'teks' => '', 'kelas' => 'foto-utama'])
                        @endif
                        <span class="keterangan-utama">
                            <span class="d-block fw-bold">Kec. {{ $utama->kecamatan->nama }} · {{ $utama->kategori->nama }}</span>
                            <span class="d-block judul-utama">{{ $utama->judul }}</span>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </section>
    @endsection
@endif

@section('isi')
<form id="berita" class="row g-3 mb-4" method="get" action="{{ route('beranda') }}">
    <div class="col-md"><input class="form-control form-control-lg" name="q" value="{{ $saring['q'] ?? '' }}" placeholder="Cari berita..." aria-label="Cari berita"></div>
    <div class="col-md-3">
        <select class="form-select form-select-lg" name="kategori" aria-label="Kategori">
            <option value="">Semua kategori</option>
            @foreach ($kategori as $k)
                <option value="{{ $k->slug }}" @selected(($saring['kategori'] ?? '') === $k->slug)>{{ $k->nama }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <select class="form-select form-select-lg" name="kecamatan" aria-label="Kecamatan">
            <option value="">Semua kecamatan</option>
            @foreach ($kecamatan as $k)
                <option value="{{ $k->slug }}" @selected(($saring['kecamatan'] ?? '') === $k->slug)>{{ $k->nama }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-auto d-grid"><button class="btn btn-lensa btn-lg px-4">Cari</button></div>
</form>

<details class="mb-4" @if (! empty($saring['kecamatan'])) open @endif>
    <summary class="fw-semibold">Pilih Kecamatan ({{ $kecamatan->count() }})</summary>
    <div class="d-flex flex-wrap gap-2 mt-2">
        @foreach ($kecamatan as $k)
            <a @class(['btn rounded-pill', 'btn-lensa' => ($saring['kecamatan'] ?? '') === $k->slug, 'btn-outline-success' => ($saring['kecamatan'] ?? '') !== $k->slug])
               href="{{ route('beranda', ['kecamatan' => $k->slug]) }}">{{ $k->nama }}</a>
        @endforeach
    </div>
</details>

<h2 class="judul-bagian">{{ array_filter($saring) ? 'Hasil pencarian' : 'Berita Terbaru' }}</h2>
<div class="row g-4">
    @forelse ($utama && $daftar->count() > 1 ? $daftar->skip(1) : $daftar as $item)
        @include('partials.kartu')
    @empty
        <p class="text-secondary">Belum ada berita yang cocok. <a href="{{ route('beranda') }}">Tampilkan semua</a></p>
    @endforelse
</div>
<div class="mt-4">{{ $daftar->links() }}</div>

@if ($galeri->isNotEmpty())
    <div class="d-flex justify-content-between align-items-center mt-5 mb-3">
        <h2 class="judul-bagian mb-0">Galeri</h2>
        <a href="{{ route('galeri') }}">Lihat semua</a>
    </div>
    <div class="row g-3">
        @foreach ($galeri as $foto)
            <div class="col-6 col-md-3"><img class="foto-galeri" src="{{ asset('storage/'.$foto->foto) }}" alt="{{ $foto->judul }}"></div>
        @endforeach
    </div>
@endif
@endsection
