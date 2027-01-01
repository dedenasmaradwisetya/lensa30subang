@extends('layouts.portal')
@section('judul', 'Lupa Kata Sandi')

@section('isi')
<div class="mx-auto kotak-auth">
    <h1 class="judul-bagian mb-2">Lupa Kata Sandi</h1>
    <p class="text-secondary mb-4">Tulis email akun Anda. Kami kirim tautan untuk membuat kata sandi baru.</p>
    @if (session('sukses'))<div class="alert alert-success">{{ session('sukses') }}</div>@endif
    <form method="post" action="{{ route('password.email') }}">
        @csrf
        @include('partials.kolom', ['id' => 'email', 'label' => 'Email', 'jenis' => 'email', 'isi' => 'email'])
        <button class="btn btn-lensa btn-lg w-100">Kirim tautan</button>
    </form>
    <p class="text-center mt-4 mb-0"><a href="{{ route('login') }}">Kembali ke halaman masuk</a></p>
</div>
@endsection
