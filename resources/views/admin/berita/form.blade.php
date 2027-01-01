@extends('layouts.admin')
@section('judul', $berita->exists ? 'Ubah Berita' : 'Tambah Berita')

@section('isi')
<h1 class="h3 mb-3">{{ $berita->exists ? 'Ubah Berita' : 'Tambah Berita' }}</h1>
<form class="card card-body form-admin" method="post" enctype="multipart/form-data"
      action="{{ $berita->exists ? route('admin.berita.update', $berita) : route('admin.berita.store') }}">
    @csrf
    @if ($berita->exists) @method('put') @endif

    <label class="form-label" for="judul">Judul</label>
    <input class="form-control mb-3" id="judul" name="judul" value="{{ old('judul', $berita->judul) }}" required maxlength="150">

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label" for="kecamatan_id">Kecamatan</label>
            <select class="form-select" id="kecamatan_id" name="kecamatan_id" required>
                <option value="">Pilih...</option>
                @foreach ($kecamatan as $k)
                    <option value="{{ $k->id }}" @selected(old('kecamatan_id', $berita->kecamatan_id) == $k->id)>{{ $k->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label" for="kategori_id">Kategori</label>
            <select class="form-select" id="kategori_id" name="kategori_id" required>
                <option value="">Pilih...</option>
                @foreach ($kategori as $k)
                    <option value="{{ $k->id }}" @selected(old('kategori_id', $berita->kategori_id) == $k->id)>{{ $k->nama }}</option>
                @endforeach
                <option value="lainnya" @selected(old('kategori_id') === 'lainnya')>Lainnya (ketik sendiri)</option>
            </select>
            <div class="mt-2" id="kotak-kategori-baru">
                <label class="form-label" for="kategori_baru">Nama kategori baru</label>
                <input @class(['form-control', 'is-invalid' => $errors->has('kategori_baru')]) id="kategori_baru" name="kategori_baru" value="{{ old('kategori_baru') }}" maxlength="60" placeholder="Contoh: Olahraga">
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label" for="tanggal">Tanggal</label>
            <input class="form-control" id="tanggal" type="date" name="tanggal" value="{{ old('tanggal', $berita->tanggal?->format('Y-m-d')) }}" required>
        </div>
        @if (auth()->user()->isAdmin())
            <div class="col-md-6 mb-3">
                <label class="form-label" for="status">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="draf" @selected(old('status', $berita->status) === 'draf')>Draf</option>
                    <option value="terbit" @selected(old('status', $berita->status) === 'terbit')>Terbit</option>
                </select>
            </div>
        @endif
    </div>

    <label class="form-label" for="isi">Isi berita</label>
    <textarea class="form-control mb-3" id="isi" name="isi" rows="8" required>{{ old('isi', $berita->isi) }}</textarea>

    <label class="form-label" for="sumber">Sumber (boleh kosong)</label>
    <input class="form-control mb-3" id="sumber" name="sumber" value="{{ old('sumber', $berita->sumber) }}" maxlength="200">

    <label class="form-label" for="foto">Foto (JPG, PNG, WEBP, maksimal 2 MB)</label>
    @if ($berita->foto)
        <img class="pratinjau mb-2" src="{{ asset('storage/'.$berita->foto) }}" alt="Foto saat ini">
    @endif
    <input class="form-control mb-3" id="foto" type="file" name="foto" accept="image/jpeg,image/png,image/webp">

    <div>
        <button class="btn btn-lensa">Simpan</button>
        <a class="btn btn-link" href="{{ route('admin.berita.index') }}">Batal</a>
    </div>
</form>
@endsection
