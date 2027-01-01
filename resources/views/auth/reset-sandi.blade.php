@extends('layouts.portal')
@section('judul', 'Kata Sandi Baru')

@section('isi')
<div class="mx-auto kotak-auth">
    <h1 class="judul-bagian">Buat Kata Sandi Baru</h1>
    <form method="post" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        @include('partials.kolom', ['id' => 'email', 'label' => 'Email', 'jenis' => 'email', 'nilai' => $email, 'isi' => 'username'])
        @include('partials.kolom-sandi', ['id' => 'password', 'label' => 'Password baru', 'isi' => 'new-password'])
        @include('partials.kolom-sandi', ['id' => 'password_confirmation', 'label' => 'Ulangi password baru', 'isi' => 'new-password'])
        <button class="btn btn-lensa btn-lg w-100">Simpan</button>
    </form>
</div>
@endsection
