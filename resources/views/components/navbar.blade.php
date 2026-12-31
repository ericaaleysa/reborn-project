@props(['orderOpen' => true])

@php
    $home = route('home');
@endphp

<header class="site-header">
    <div class="wrap nav">
        <a href="{{ $home }}" class="logo">{{ config('reborn.site_name') }}</a>

        <button type="button" class="nav-toggle" data-nav-toggle aria-expanded="false" aria-controls="site-menu">Menu</button>

        <nav id="site-menu" class="menu" aria-label="Utama">
            <ul class="menu-links">
                <li><a href="{{ $home }}" @if (request()->routeIs('home')) aria-current="page" @endif>Beranda</a></li>
                <li><a href="{{ $home }}#showroom">Portofolio</a></li>
                <li><a href="{{ $home }}#komisi">Komisi</a></li>
                <li><a href="{{ $home }}#cara-pesan">Cara pesan</a></li>
                <li><a href="{{ $home }}#slot">Antrean</a></li>
                {{-- Tautan Tentang dan Blog baru muncul setelah halamannya dibuat (rute bernama about dan blog). --}}
                @if (\Illuminate\Support\Facades\Route::has('about'))
                    <li><a href="{{ route('about') }}">Tentang</a></li>
                @endif
                @if (\Illuminate\Support\Facades\Route::has('blog'))
                    <li><a href="{{ route('blog') }}">Blog</a></li>
                @endif
            </ul>

            <div class="menu-actions">
                @auth
                    <a class="user-link" href="{{ route('account') }}">{{ auth()->user()->username ?? 'Akun' }}</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-small btn-outline">Keluar</button>
                    </form>
                @else
                    <a class="user-link" href="{{ route('login') }}">Masuk</a>
                    <a class="btn btn-small btn-outline" href="{{ route('register') }}">Daftar</a>
                @endauth

                <x-order-button :open="$orderOpen" label="Pesan" class="btn-small" />
            </div>
        </nav>
    </div>
</header>
