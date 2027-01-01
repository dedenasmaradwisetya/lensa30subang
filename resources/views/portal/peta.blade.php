@extends('layouts.portal')
@section('judul', 'Peta Kecamatan')

@push('kepala')
    <link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}">
@endpush

@section('isi')
<h1 class="judul-bagian mb-2">Peta {{ $kecamatan->count() }} Kecamatan di Subang</h1>
<p class="mb-4">Klik tanda di peta atau nama kecamatan untuk melihat letaknya.</p>

<div class="row g-4">
    <div class="col-lg-8">
        <div id="peta" class="peta" role="region" aria-label="Peta kecamatan di Kabupaten Subang"></div>
        <button type="button" class="btn btn-outline-success mt-3" id="peta-semua">Tampilkan semua kecamatan</button>
    </div>
    <div class="col-lg-4">
        <div class="daftar-peta">
            @foreach ($kecamatan->groupBy('bagian') as $bagian => $isi)
                <h2 class="h5 mt-3"><span class="warna-bagian {{ strtolower($bagian) }}"></span>Subang {{ $bagian }} ({{ $isi->count() }})</h2>
                @foreach ($isi as $k)
                    <button type="button" class="pilih-kecamatan" data-slug="{{ $k['slug'] }}">
                        <span class="nomor {{ strtolower($bagian) }}">{{ $k['nomor'] }}</span>{{ $k['nama'] }}
                    </button>
                @endforeach
            @endforeach
        </div>
    </div>
</div>
<p class="text-secondary mt-4">Pembagian utara, tengah, dan selatan dibuat menurut letak di peta, bukan pembagian resmi. Batas wilayah: <a href="https://github.com/cahyadsn/wilayah_boundaries">wilayah_boundaries</a> (Lisensi MIT), garisnya disederhanakan.</p>
@endsection

@push('skrip')
    <script src="{{ asset('vendor/leaflet/leaflet.js') }}"></script>
    <script>window.KECAMATAN = @json($kecamatan);</script>
    <script src="{{ asset('js/peta.js') }}?v=1"></script>
@endpush
