@extends('layouts.app')

@section('title', config('reborn.site_name').': komisi ilustrasi digital')

@section('content')
    {{-- Section 3: hero --}}
    <x-hero :batch="$batch" />

    {{-- Section 4: info batch dan slot --}}
    <section class="section" id="slot">
        <div class="wrap">
            <x-section-heading
                title="Batch dan antrean"
                lead="Lihat slot yang masih kosong sebelum memesan."
                :sample="$isSample ?? false" />
            <x-batch-slots :batch="$batch" :slots="$slots" />
        </div>
    </section>

    {{-- Section 5: showroom --}}
    <section class="section section-alt" id="showroom">
        <div class="wrap">
            <x-section-heading
                title="Showroom"
                lead="Karya terbaru."
                :sample="$isSample ?? false" />
            <div class="art-grid">
                @foreach ($artworks as $artwork)
                    <x-portfolio-card :artwork="$artwork" />
                @endforeach
            </div>
            @if (\Illuminate\Support\Facades\Route::has('portfolio'))
                <p class="more"><a href="{{ route('portfolio') }}">Lihat semua karya</a></p>
            @endif
        </div>
    </section>

    {{-- Section 6: ringkasan komisi --}}
    <section class="section" id="komisi">
        <div class="wrap">
            <x-section-heading
                title="Jenis komisi"
                lead="Harga dalam Rupiah. Add-on dan detail lengkap ada di halaman Komisi."
                :sample="$isSample ?? false" />
            <div class="catalog-grid">
                @foreach ($catalog as $item)
                    <x-catalog-card :item="$item" />
                @endforeach
            </div>
            <div class="cta-row">
                <x-order-button :open="$batch['is_open']" />
                @if (\Illuminate\Support\Facades\Route::has('commission.index'))
                    <a class="btn btn-outline" href="{{ route('commission.index') }}">Semua detail komisi</a>
                @endif
            </div>
        </div>
    </section>

    {{-- Section 7: cara pesan singkat --}}
    <section class="section section-alt" id="cara-pesan">
        <div class="wrap">
            <x-section-heading title="Cara pesan" lead="Empat langkah dari memilih sampai menerima hasil." />
            <ol class="steps">
                <x-step-card number="1" title="Pilih dan isi form">
                    Pilih katalog dan add-on, lalu kirim form order. Kamu perlu akun dengan email terverifikasi.
                </x-step-card>
                <x-step-card number="2" title="Masuk antrean">
                    Pesananmu langsung memegang satu slot batch. Hubungi lewat WhatsApp atau Discord dengan pesan yang sudah disiapkan.
                </x-step-card>
                <x-step-card number="3" title="Sketsa dan revisi">
                    Sketsa dikirim lewat chat. Revisi berjalan sampai kamu setuju dan tidak ada perubahan lagi.
                </x-step-card>
                <x-step-card number="4" title="Bayar dan terima hasil">
                    Bayar setelah sketsa disetujui. Hasil akhir dikirim langsung ke emailmu.
                </x-step-card>
            </ol>
        </div>
    </section>
@endsection
