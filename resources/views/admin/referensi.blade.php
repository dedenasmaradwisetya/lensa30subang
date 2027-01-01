@extends('layouts.admin')
@section('judul', ucfirst($jenis))

@section('isi')
<h1 class="h3 mb-3">Kelola {{ ucfirst($jenis) }}</h1>
<div class="row g-2 mb-3">
    <form class="col-lg-6 d-flex gap-2" method="get">
        <input class="form-control" name="q" value="{{ $q }}" placeholder="Cari {{ $jenis }}..." aria-label="Cari">
        <button class="btn btn-outline-success">Cari</button>
    </form>
    <form class="col-lg-6 d-flex gap-2" method="post" action="{{ route('admin.referensi.store', $jenis) }}">
        @csrf
        <input class="form-control" name="nama" placeholder="Nama {{ $jenis }} baru" aria-label="Nama baru" required maxlength="60">
        <button class="btn btn-lensa">Tambah</button>
    </form>
</div>
<div class="table-responsive bg-white rounded border">
    <table class="table align-middle mb-0">
        <thead><tr><th>Nama</th><th>Jumlah berita</th><th>Hapus</th></tr></thead>
        <tbody>
        @forelse ($daftar as $item)
            <tr>
                <td>
                    <form class="d-flex gap-2" method="post" action="{{ route('admin.referensi.update', [$jenis, $item->id]) }}">
                        @csrf @method('put')
                        <input class="form-control form-control-sm" name="nama" value="{{ $item->nama }}" aria-label="Nama" required maxlength="60">
                        <button class="btn btn-sm btn-outline-primary">Simpan</button>
                    </form>
                </td>
                <td>{{ $item->berita_count }}</td>
                <td>
                    <form method="post" action="{{ route('admin.referensi.destroy', [$jenis, $item->id]) }}" onsubmit="return confirm('Hapus data ini?')">
                        @csrf @method('delete')
                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="3" class="text-secondary">Tidak ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
