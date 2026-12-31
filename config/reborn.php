<?php

return [

    /*
    | Nama situs dan kalimat singkat di bawah logo/hero.
    | Nanti bisa diganti dengan nilai dari tabel Setting (admin).
    */
    'site_name' => env('REBORN_SITE_NAME', 'ReBORN'),
    'tagline' => env('REBORN_TAGLINE', 'Komisi ilustrasi digital, portofolio, dan blog.'),

    /*
    | Kontak pemilik. Yang kosong tidak ditampilkan.
    | whatsapp: angka saja dengan kode negara, mis. 6281234567890
    */
    'contact_email' => env('REBORN_CONTACT_EMAIL', 'kontak@example.com'),
    'whatsapp' => env('REBORN_WHATSAPP'),
    'discord_url' => env('REBORN_DISCORD_URL'),

    /*
    | Pengaturan data contoh Beranda (sebelum tabel batch/katalog/dll. ada).
    | batch_status: open atau closed
    */
    'sample' => [
        'batch_status' => env('REBORN_SAMPLE_BATCH_STATUS', 'open'),
    ],

];
