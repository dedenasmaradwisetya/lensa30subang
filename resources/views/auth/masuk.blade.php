@extends('layouts.portal')
@section('judul', 'Masuk')

@section('isi')
<div class="mx-auto kotak-auth">
    <h1 class="judul-bagian text-center">Masuk</h1>
    @include('partials.pesan')
    <form method="post" action="{{ route('login') }}">
        @csrf
        <label class="form-label" for="email">Email</label>
        <input class="form-control mb-3" id="email" type="email" name="email" value="{{ old('email') }}" required>
        <label class="form-label" for="password">Password</label>
        <input class="form-control mb-3" id="password" type="password" name="password" required>
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="ingat" id="ingat">
            <label class="form-check-label" for="ingat">Ingat saya</label>
        </div>
        <button class="btn btn-lensa w-100">Masuk</button>
    </form>
    <p class="text-center mt-3">Belum punya akun? <a href="{{ route('daftar') }}">Daftar sebagai penulis</a></p>
</div>
@endsection
