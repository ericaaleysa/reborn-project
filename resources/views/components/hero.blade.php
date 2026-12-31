@props(['batch'])

<section class="hero" id="beranda">
    <div class="wrap hero-grid">
        <div class="hero-text">
            <x-batch-status :batch="$batch" :show-quota="true" />

            <h1>Ilustrasi digital, <span>dipesan dengan jelas.</span></h1>
            <p class="hero-lead">
                {{ config('reborn.tagline') }}
                Antrean terbuka, syarat jelas, dan bayar setelah sketsa disetujui.
            </p>

            <div class="hero-actions">
                <a class="btn btn-light" href="{{ route('home') }}#komisi">Lihat komisi</a>
                <x-order-button :open="$batch['is_open']" class="btn-accent" />
            </div>
        </div>

        <div class="hero-art" aria-hidden="true">
            @if (file_exists(public_path('images/oc-hero.png')))
                <img src="{{ asset('images/oc-hero.png') }}" alt="">
            @else
                <svg viewBox="0 0 320 320" class="hero-rings">
                    <circle cx="160" cy="160" r="150" />
                    <circle cx="160" cy="160" r="110" />
                    <circle cx="160" cy="160" r="70" />
                    <circle cx="160" cy="160" r="30" />
                </svg>
            @endif
        </div>
    </div>
</section>
