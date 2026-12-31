@php
    $home = route('home');
@endphp

<footer class="site-footer">
    <div class="wrap footer-grid">
        <div>
            <p class="footer-logo">{{ config('reborn.site_name') }}</p>
            <p class="footer-text">{{ config('reborn.tagline') }}</p>
        </div>

        <nav aria-label="Tautan bawah">
            <ul class="footer-links">
                <li><a href="{{ $home }}#cara-pesan">Cara pesan</a></li>
                @if (\Illuminate\Support\Facades\Route::has('tos'))
                    <li><a href="{{ route('tos') }}">Syarat dan Ketentuan</a></li>
                @endif
                @if (\Illuminate\Support\Facades\Route::has('faq'))
                    <li><a href="{{ route('faq') }}">FAQ</a></li>
                @endif
                @if (\Illuminate\Support\Facades\Route::has('about'))
                    <li><a href="{{ route('about') }}">Tentang</a></li>
                @endif
            </ul>
        </nav>

        <p class="footer-note">
            Karya di website ini tidak boleh dipakai untuk melatih AI.
        </p>
    </div>
    <div class="wrap footer-bottom">
        <small>&copy; {{ date('Y') }} {{ config('reborn.site_name') }}. Semua hak dilindungi.</small>
    </div>
</footer>
