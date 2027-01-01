<!doctype html>
<html lang="id" class="kelola">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') · Kelola Lensa 30</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/lensa.css') }}?v=3">
</head>
<body class="bg-light">
<div class="container-fluid">
    <div class="row">
        <nav class="col-md-3 col-lg-2 bg-lensa menu-admin p-3">
            <div class="text-white fw-bold fs-5 mb-1">Lensa 30</div>
            <div class="text-white-50 small mb-3">{{ auth()->user()->name }} ({{ auth()->user()->role }})</div>
            <div class="nav nav-pills flex-column gap-1">
                <a @class(['nav-link', 'active' => request()->routeIs('admin.berita.*')]) href="{{ route('admin.berita.index') }}">Kelola Berita</a>
                @if (auth()->user()->isAdmin())
                    <a @class(['nav-link', 'active' => request()->is('admin/kategori*')]) href="{{ route('admin.referensi.index', 'kategori') }}">Kategori</a>
                    <a @class(['nav-link', 'active' => request()->is('admin/kecamatan*')]) href="{{ route('admin.referensi.index', 'kecamatan') }}">Kecamatan</a>
                    <a @class(['nav-link', 'active' => request()->routeIs('admin.galeri.*')]) href="{{ route('admin.galeri.index') }}">Galeri</a>
                    <a @class(['nav-link', 'active' => request()->routeIs('admin.pengguna.*')]) href="{{ route('admin.pengguna.index') }}">Pengguna</a>
                @endif
                <a @class(['nav-link', 'active' => request()->routeIs('admin.kata-sandi')]) href="{{ route('admin.kata-sandi') }}">Ganti Kata Sandi</a>
                <a class="nav-link" href="{{ route('beranda') }}">Lihat Website</a>
                <form method="post" action="{{ route('keluar') }}">
                    @csrf
                    <button class="nav-link">Keluar</button>
                </form>
            </div>
        </nav>
        <main class="col-md-9 col-lg-10 p-4">
            @include('partials.pesan')
            @yield('isi')
        </main>
    </div>
</div>
</body>
</html>
