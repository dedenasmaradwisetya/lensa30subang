<!doctype html>
<html lang="id" class="portal">
<head>
    <title>@yield('judul') · Lensa 30 Subang</title>
    @include('partials.kepala')
</head>
<body>
<main class="container-fluid lebar py-5 text-center">
    <h1 class="judul-sampul mt-5">@yield('judul')</h1>
    <p class="teks-sampul">@yield('pesan')</p>
    <a class="btn btn-lensa btn-lg" href="{{ url('/') }}">Ke beranda</a>
</main>
</body>
</html>
