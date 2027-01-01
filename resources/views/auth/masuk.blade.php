@extends('layouts.portal')
@section('judul', 'Masuk')

@section('isi')
<div class="mx-auto kotak-auth">
    <h1 class="judul-bagian mb-2">Masuk</h1>
    <p class="text-secondary mb-4">Untuk penulis dan admin Lensa 30 Subang.</p>
    @if (session('sukses'))<div class="alert alert-success">{{ session('sukses') }}</div>@endif
    <form method="post" action="{{ route('login') }}">
        @csrf
        @include('partials.kolom', ['id' => 'email', 'label' => 'Email', 'jenis' => 'email', 'isi' => 'username'])
        @include('partials.kolom-sandi', ['id' => 'password', 'label' => 'Password', 'isi' => 'current-password'])
        <div class="d-flex flex-wrap justify-content-between gap-2 mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="ingat" id="ingat" value="1">
                <label class="form-check-label" for="ingat">Ingat saya</label>
            </div>
            <a href="{{ route('password.request') }}">Lupa kata sandi?</a>
        </div>
        <button class="btn btn-lensa btn-lg w-100">Masuk</button>
    </form>
    <p class="text-center mt-4 mb-0">Belum punya akun? <a href="{{ route('daftar') }}">Daftar sebagai penulis</a></p>
</div>
@endsection
