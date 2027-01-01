@extends('layouts.admin')
@section('judul', $galeri->exists ? 'Ubah Foto' : 'Tambah Foto')

@section('isi')
<h1 class="h3 mb-3">{{ $galeri->exists ? 'Ubah Foto' : 'Tambah Foto' }}</h1>
<form class="card card-body form-admin" method="post" enctype="multipart/form-data"
      action="{{ $galeri->exists ? route('admin.galeri.update', $galeri) : route('admin.galeri.store') }}">
    @csrf
    @if ($galeri->exists) @method('put') @endif

    <label class="form-label" for="judul">Judul</label>
    <input class="form-control mb-3" id="judul" name="judul" value="{{ old('judul', $galeri->judul) }}" required maxlength="100">
    <label class="form-label" for="kecamatan_id">Kecamatan (boleh kosong)</label>
    <select class="form-select mb-3" id="kecamatan_id" name="kecamatan_id">
        <option value="">-</option>
        @foreach ($kecamatan as $k)
            <option value="{{ $k->id }}" @selected(old('kecamatan_id', $galeri->kecamatan_id) == $k->id)>{{ $k->nama }}</option>
        @endforeach
    </select>
    <label class="form-label" for="keterangan">Keterangan</label>
    <input class="form-control mb-3" id="keterangan" name="keterangan" value="{{ old('keterangan', $galeri->keterangan) }}" maxlength="255">
    <label class="form-label" for="foto">Foto (JPG, PNG, WEBP, maksimal 2 MB)</label>
    @if ($galeri->foto)
        <img class="pratinjau mb-2" src="{{ asset('storage/'.$galeri->foto) }}" alt="Foto saat ini">
    @endif
    <input class="form-control mb-3" id="foto" type="file" name="foto" accept="image/jpeg,image/png,image/webp" @required(! $galeri->exists)>

    <div>
        <button class="btn btn-lensa">Simpan</button>
        <a class="btn btn-link" href="{{ route('admin.galeri.index') }}">Batal</a>
    </div>
</form>
@endsection
