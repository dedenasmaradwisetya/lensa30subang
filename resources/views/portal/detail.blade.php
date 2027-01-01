@extends('layouts.portal')
@section('judul', $berita->judul)

@section('isi')
<article class="mx-auto artikel">
    @if ($berita->status === 'draf')
        <div class="alert alert-warning">Ini masih draf dan belum tampil untuk pengunjung.</div>
    @endif
    <div class="label-berita">Kec. {{ $berita->kecamatan->nama }} · {{ $berita->kategori->nama }}</div>
    <h1 class="judul-bagian mt-2">{{ $berita->judul }}</h1>
    <p class="text-secondary">{{ $berita->tanggal->format('d-m-Y') }} · ditulis oleh {{ $berita->penulis->name }}</p>
    @if ($berita->foto)
        @include('partials.bingkai', ['foto' => $berita->foto, 'teks' => $berita->judul, 'kelas' => 'foto-artikel'])
    @endif
    <div class="isi-berita">{{ $berita->isi }}</div>
    @if ($berita->sumber)
        <p class="text-secondary mt-3">Sumber: {{ $berita->sumber }}</p>
    @endif
    <div class="d-flex flex-wrap gap-2 mt-4">
        <a class="btn btn-lensa" target="_blank" rel="noopener" href="https://wa.me/?text={{ rawurlencode($berita->judul.' '.route('berita.detail', $berita)) }}">Bagikan ke WhatsApp</a>
        <a class="btn btn-outline-success" href="{{ route('beranda') }}">Kembali ke beranda</a>
    </div>
</article>

@if ($terkait->isNotEmpty())
    <h2 class="judul-bagian mt-5">Berita terkait</h2>
    <div class="row g-4">
        @foreach ($terkait as $item)
            @include('partials.kartu')
        @endforeach
    </div>
@endif
@endsection
