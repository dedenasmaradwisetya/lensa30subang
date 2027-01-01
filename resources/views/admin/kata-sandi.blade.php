@extends('layouts.admin')
@section('judul', 'Ganti Kata Sandi')

@section('isi')
<h1 class="h3 mb-3">Ganti Kata Sandi</h1>
<form class="kotak-auth" method="post" action="{{ route('admin.kata-sandi.update') }}">
    @csrf
    @method('put')
    @include('partials.kolom-sandi', ['id' => 'password_lama', 'label' => 'Password lama', 'isi' => 'current-password'])
    @include('partials.kolom-sandi', ['id' => 'password', 'label' => 'Password baru', 'isi' => 'new-password'])
    @include('partials.kolom-sandi', ['id' => 'password_confirmation', 'label' => 'Ulangi password baru', 'isi' => 'new-password'])
    <button class="btn btn-lensa">Simpan</button>
</form>
@endsection
