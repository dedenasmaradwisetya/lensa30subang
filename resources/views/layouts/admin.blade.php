<!doctype html>
<html lang="id" class="kelola">
<head>
    <title>@yield('judul') · Kelola Lensa 30</title>
    @include('partials.kepala')
</head>
<body class="bg-body-tertiary">
<div class="container-fluid">
    <div class="row">
        <nav class="col-md-3 col-lg-2 bg-lensa menu-admin p-3">
            <a class="logo logo-kecil" href="{{ route('beranda') }}">@include('partials.logo')</a>
            <a class="d-flex align-items-center gap-2 text-white text-decoration-none my-3" href="{{ route('admin.profil') }}">
                @include('partials.avatar', ['user' => auth()->user()])
                <span>{{ auth()->user()->name }}<span class="d-block small">{{ ucfirst(auth()->user()->role) }}</span></span>
            </a>
            <div class="nav nav-pills flex-column gap-1">
                <a @class(['nav-link', 'active' => request()->routeIs('admin.dashboard')]) href="{{ route('admin.dashboard') }}">Ringkasan</a>
                <a @class(['nav-link', 'active' => request()->routeIs('admin.berita.*')]) href="{{ route('admin.berita.index') }}">Kelola Berita</a>
                @if (auth()->user()->isAdmin())
                    <a @class(['nav-link', 'active' => request()->is('admin/kategori*')]) href="{{ route('admin.referensi.index', 'kategori') }}">Kategori</a>
                    <a @class(['nav-link', 'active' => request()->is('admin/kecamatan*')]) href="{{ route('admin.referensi.index', 'kecamatan') }}">Kecamatan</a>
                    <a @class(['nav-link', 'active' => request()->routeIs('admin.galeri.*')]) href="{{ route('admin.galeri.index') }}">Galeri</a>
                    <a @class(['nav-link', 'active' => request()->routeIs('admin.pengguna.*')]) href="{{ route('admin.pengguna.index') }}">Pengguna</a>
                @endif
                <a @class(['nav-link', 'active' => request()->routeIs('admin.profil')]) href="{{ route('admin.profil') }}">Profil</a>
                <a @class(['nav-link', 'active' => request()->routeIs('admin.kata-sandi')]) href="{{ route('admin.kata-sandi') }}">Ganti Kata Sandi</a>
                <a class="nav-link" href="{{ route('beranda') }}">Lihat Website</a>
                <form method="post" action="{{ route('keluar') }}">
                    @csrf
                    <button class="nav-link">Keluar</button>
                </form>
            </div>
            <div class="mt-3">@include('partials.tombol-tema')</div>
        </nav>
        <main class="col-md-9 col-lg-10 p-4">
            @include('partials.pesan')
            @yield('isi')
        </main>
    </div>
</div>
</body>
</html>
