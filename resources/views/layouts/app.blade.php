<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('reborn.site_name'))</title>
    <meta name="description" content="{{ config('reborn.tagline') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800=Nunito+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/reborn.css') }}">
</head>
<body>
    <a class="skip-link" href="#utama">Lewati ke konten</a>

    {{-- Section 1: banner slider (info batch, maintenance, pengumuman, kontak) --}}
    <x-banner-slider :banners="$banners ?? []" />

    {{-- Section 2: navbar --}}
    <x-navbar :order-open="$batch['is_open'] ?? true" />

    <main id="utama">
        @yield('content')
    </main>

    {{-- Section 8: footer --}}
    <x-footer />

    <script src="{{ asset('js/reborn.js') }}" defer></script>
</body>
</html>
