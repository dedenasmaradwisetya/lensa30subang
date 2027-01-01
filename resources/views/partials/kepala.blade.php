<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
<link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('css/lensa.css') }}?v=11">
{{-- Dijalankan lebih dulu supaya layar tidak berkedip putih saat mode gelap --}}
<script>
    try { if (localStorage.getItem('tema') === 'dark') document.documentElement.dataset.bsTheme = 'dark'; } catch (e) {}
</script>
<script src="{{ asset('js/lensa.js') }}?v=8" defer></script>
