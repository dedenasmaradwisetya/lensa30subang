@extends('layouts.admin')
@section('judul', 'Ringkasan')

@section('isi')
<div class="d-flex flex-wrap justify-content-between gap-2 mb-4">
    <h1 class="h3 mb-0">Halo, {{ auth()->user()->name }}</h1>
    <a class="btn btn-lensa" href="{{ route('admin.berita.create') }}">+ Tambah Berita</a>
</div>

<div class="row g-3 mb-4">
    @foreach ($angka as $nama => $jumlah)
        <div class="col-6 col-xl-3">
            <div class="card card-body h-100">
                <div class="fs-2 fw-bold">{{ $jumlah }}</div>
                <div class="text-secondary">{{ $nama }}</div>
            </div>
        </div>
    @endforeach
</div>

<h2 class="h5">{{ auth()->user()->isAdmin() ? 'Draf yang perlu diperiksa' : 'Draf Anda, menunggu diterbitkan admin' }}</h2>
<div class="list-group mb-4">
    @forelse ($draf as $item)
        <a class="list-group-item list-group-item-action" href="{{ route('admin.berita.edit', $item) }}">
            <span class="fw-semibold">{{ $item->judul }}</span>
            <span class="text-secondary d-block">Kec. {{ $item->kecamatan->nama }} · {{ $item->penulis->name }}</span>
        </a>
    @empty
        <div class="list-group-item text-secondary">Tidak ada draf.</div>
    @endforelse
</div>

@if ($kosong->isNotEmpty())
    <h2 class="h5">{{ $kosong->count() }} kecamatan belum punya berita</h2>
    <p class="text-secondary">{{ $kosong->join(', ') }}.</p>
@endif
@endsection
