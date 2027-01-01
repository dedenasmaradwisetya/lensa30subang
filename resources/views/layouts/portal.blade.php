<!doctype html>
<html lang="id" class="portal">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Beranda') · Lensa 30 Subang</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/lensa.css') }}?v=3">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-lensa sticky-top">
    <div class="container-fluid lebar">
        <a class="navbar-brand fw-bold" href="{{ route('beranda') }}">Lensa 30 Subang</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto me-lg-4">
                <li class="nav-item"><a @class(['nav-link', 'active' => request()->routeIs('beranda')]) href="{{ route('beranda') }}">Beranda</a></li>
                <li class="nav-item"><a @class(['nav-link', 'active' => request()->routeIs('galeri')]) href="{{ route('galeri') }}">Galeri</a></li>
                <li class="nav-item"><a @class(['nav-link', 'active' => request()->routeIs('tentang')]) href="{{ route('tentang') }}">Tentang</a></li>
            </ul>
            @auth
                <a class="btn btn-warning fw-semibold" href="{{ route('admin.berita.index') }}">Halaman Kelola</a>
            @else
                <a class="btn btn-warning fw-semibold" href="{{ route('login') }}">Masuk / Daftar</a>
            @endauth
        </div>
    </div>
</nav>
@yield('sampul')
<main class="container-fluid lebar py-5">
    @yield('isi')
</main>
<footer class="bg-lensa text-white py-4 mt-4">
    <div class="container-fluid lebar">Lensa 30 Subang · Cerita warga dari 30 kecamatan. Proyek tugas kuliah, bukan situs resmi pemerintah.</div>
</footer>
<script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
