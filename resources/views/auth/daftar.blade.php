@extends('layouts.portal')
@section('judul', 'Daftar Penulis')

@section('isi')
<div class="mx-auto kotak-auth">
    <h1 class="judul-bagian mb-2">Daftar Penulis</h1>
    <p class="text-secondary mb-4">Kirim berita dari kecamatan Anda. Admin memeriksanya dulu sebelum terbit.</p>
    <form method="post" action="{{ route('daftar') }}">
        @csrf
        @include('partials.kolom', ['id' => 'name', 'label' => 'Nama lengkap', 'isi' => 'name'])
        @include('partials.kolom', ['id' => 'email', 'label' => 'Email', 'jenis' => 'email', 'isi' => 'email'])
        @include('partials.kolom', ['id' => 'no_hp', 'label' => 'Nomor HP', 'jenis' => 'tel', 'contoh' => '08xxxxxxxxxx', 'isi' => 'tel'])
        @include('partials.kolom-sandi', ['id' => 'password', 'label' => 'Password', 'isi' => 'new-password'])
        @include('partials.kolom-sandi', ['id' => 'password_confirmation', 'label' => 'Ulangi password', 'isi' => 'new-password'])
        <button class="btn btn-lensa btn-lg w-100 mt-2">Daftar</button>
    </form>
    <p class="text-center mt-4 mb-0">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
</div>
@endsection
