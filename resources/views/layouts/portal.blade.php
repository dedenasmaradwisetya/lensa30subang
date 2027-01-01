<!doctype html>
<html lang="id" class="portal">
<head>
    <title>@yield('judul', 'Beranda') · Lensa 30 Subang</title>
    @include('partials.kepala')
    @stack('kepala')
</head>
<body>
<nav class="navbar navbar-expand-xl navbar-dark bg-lensa sticky-top">
    <div class="container-fluid lebar">
        <a class="navbar-brand logo" href="{{ route('beranda') }}">@include('partials.logo')</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto me-xl-4">
                <li class="nav-item"><a @class(['nav-link', 'active' => request()->routeIs('beranda')]) href="{{ route('beranda') }}">Beranda</a></li>
                <li class="nav-item"><a @class(['nav-link', 'active' => request()->routeIs('peta')]) href="{{ route('peta') }}">Peta</a></li>
                <li class="nav-item"><a @class(['nav-link', 'active' => request()->routeIs('galeri')]) href="{{ route('galeri') }}">Galeri</a></li>
                <li class="nav-item"><a @class(['nav-link', 'active' => request()->routeIs('tentang')]) href="{{ route('tentang') }}">Tentang</a></li>
            </ul>
            <div class="d-flex flex-wrap align-items-center gap-2">
            @include('partials.tombol-tema')
            @auth
                <a class="btn btn-warning fw-semibold" href="{{ route('admin.dashboard') }}">Halaman Kelola</a>
                <a href="{{ route('admin.profil') }}" aria-label="Profil {{ auth()->user()->name }}">@include('partials.avatar', ['user' => auth()->user()])</a>
            @else
                <a class="btn btn-warning fw-semibold" href="{{ route('login') }}">Masuk / Daftar</a>
            @endauth
            </div>
        </div>
    </div>
</nav>
@yield('sampul')
<main class="container-fluid lebar py-5">
    @yield('isi')
</main>
<footer class="bg-lensa text-white py-4 mt-4">
    <div class="container-fluid lebar">
        <div class="d-flex flex-wrap gap-4 mb-3">
            <a class="link-light" href="{{ route('beranda') }}">Beranda</a>
            <a class="link-light" href="{{ route('peta') }}">Peta</a>
            <a class="link-light" href="{{ route('galeri') }}">Galeri</a>
            <a class="link-light" href="{{ route('tentang') }}">Tentang</a>
            @guest<a class="link-light" href="{{ route('daftar') }}">Daftar sebagai penulis</a>@endguest
        </div>
        Lensa 30 Subang · Cerita warga dari 30 kecamatan. Proyek tugas kuliah, bukan situs resmi pemerintah.
    </div>
</footer>
<script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
@stack('skrip')
</body>
</html>
