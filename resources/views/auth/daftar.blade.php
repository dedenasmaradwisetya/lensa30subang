@extends('layouts.portal')
@section('judul', 'Daftar')

@section('isi')
<div class="mx-auto kotak-auth">
    <h1 class="judul-bagian text-center">Daftar Penulis</h1>
    @include('partials.pesan')
    <form method="post" action="{{ route('daftar') }}">
        @csrf
        <label class="form-label" for="name">Nama</label>
        <input class="form-control mb-3" id="name" name="name" value="{{ old('name') }}" required>
        <label class="form-label" for="email">Email</label>
        <input class="form-control mb-3" id="email" type="email" name="email" value="{{ old('email') }}" required>
        <label class="form-label" for="password">Password (minimal 8 karakter)</label>
        <input class="form-control mb-3" id="password" type="password" name="password" required minlength="8">
        <label class="form-label" for="password_confirmation">Ulangi password</label>
        <input class="form-control mb-3" id="password_confirmation" type="password" name="password_confirmation" required>
        <button class="btn btn-lensa w-100">Daftar</button>
    </form>
    <p class="text-center mt-3">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
</div>
@endsection
