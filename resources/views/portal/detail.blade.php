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
        <img class="img-fluid rounded mb-3" src="{{ asset('storage/'.$berita->foto) }}" alt="{{ $berita->judul }}">
    @endif
    <div class="isi-berita">{{ $berita->isi }}</div>
    @if ($berita->sumber)
        <p class="text-secondary mt-3">Sumber: {{ $berita->sumber }}</p>
    @endif
    <a class="btn btn-outline-success mt-3" href="{{ route('beranda') }}">Kembali ke beranda</a>
</article>
@endsection
