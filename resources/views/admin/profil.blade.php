@extends('layouts.admin')
@section('judul', 'Profil')

@section('isi')
<h1 class="h3 mb-3">Profil Saya</h1>
<form class="card card-body form-admin mb-4" method="post" enctype="multipart/form-data" action="{{ route('admin.profil.update') }}">
    @csrf
    @method('put')
    <div class="d-flex align-items-center gap-3 mb-3">
        <span class="avatar-besar">@include('partials.avatar')</span>
        <div>
            <div class="fw-bold fs-5">{{ $user->name }}</div>
            <div class="text-secondary">{{ $user->email }} · {{ ucfirst($user->role) }}</div>
        </div>
    </div>
    @include('partials.kolom', ['id' => 'name', 'label' => 'Nama', 'nilai' => $user->name, 'isi' => 'name'])
    @include('partials.kolom', ['id' => 'no_hp', 'label' => 'Nomor HP (boleh kosong)', 'jenis' => 'tel', 'nilai' => $user->no_hp, 'contoh' => '08xxxxxxxxxx', 'isi' => 'tel', 'wajib' => false])
    <label class="form-label" for="foto">Foto profil (JPG, PNG, WEBP, maksimal 2 MB)</label>
    <input class="form-control mb-3" id="foto" type="file" name="foto" accept="image/jpeg,image/png,image/webp">
    <div>
        <button class="btn btn-lensa">Simpan</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.kata-sandi') }}">Ganti Kata Sandi</a>
    </div>
</form>

<details class="form-admin" @if ($errors->has('password_hapus')) open @endif>
    <summary class="text-danger fw-semibold">Hapus akun saya</summary>
    <form class="card card-body mt-2" method="post" action="{{ route('admin.profil.destroy') }}" onsubmit="return confirm('Hapus akun dan semua berita Anda? Tidak bisa dikembalikan.')">
        @csrf
        @method('delete')
        <p>Akun dan semua berita yang Anda tulis akan dihapus permanen.</p>
        @include('partials.kolom-sandi', ['id' => 'password_hapus', 'label' => 'Tulis password untuk melanjutkan', 'isi' => 'current-password'])
        <div><button class="btn btn-danger">Hapus akun</button></div>
    </form>
</details>
@endsection
