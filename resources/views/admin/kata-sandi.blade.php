@extends('layouts.admin')
@section('judul', 'Ganti Kata Sandi')

@section('isi')
<h1 class="h3 mb-3">Ganti Kata Sandi</h1>
<form class="kotak-auth" method="post" action="{{ route('admin.kata-sandi.update') }}">
    @csrf
    @method('put')
    <label class="form-label" for="password_lama">Password lama</label>
    <input class="form-control mb-3" id="password_lama" type="password" name="password_lama" required autocomplete="current-password">
    <label class="form-label" for="password">Password baru (minimal 8 karakter)</label>
    <input class="form-control mb-3" id="password" type="password" name="password" required minlength="8" autocomplete="new-password">
    <label class="form-label" for="password_confirmation">Ulangi password baru</label>
    <input class="form-control mb-3" id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
    <button class="btn btn-lensa">Simpan</button>
</form>
@endsection
