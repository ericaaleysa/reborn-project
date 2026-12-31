<?php

namespace App\Support;

use App\Models\User;

/**
 * DATA CONTOH untuk Beranda. Dipakai sementara sampai model Batch, CatalogItem,
 * Artwork, Order, dan Banner ada. Saat modelnya jadi, ganti pemanggilan di
 * HomeController dengan query asli; tampilan (Blade) tidak perlu diubah
 * selama bentuk array-nya sama.
 */
class SampleHomeData
{
    public static function batch(): array
    {
        $open = config('reborn.sample.batch_status', 'open') === 'open';

        return [
            'name' => 'Batch 1',
            'is_open' => $open,
            'quota' => 8,
            'used' => 5,
            'opens_at' => now()->subDays(3)->locale('id'),
            'closes_at' => now()->addDays(18)->locale('id'),
        ];
    }

    /**
     * Slot 1 sampai kuota. state: filled | anon | mine | empty
     * Slot milik pengguna yang login tampil "Anda" dengan progres dan status bayar
     * (hanya pengguna itu yang melihatnya).
     */
    public static function slots(?User $user): array
    {
        $batch = self::batch();
        $names = ['kaori_99', 'Klien #2', 'mochi_chan', 'sora_n', 'nami_07'];
        $states = ['filled', 'anon', 'filled', 'filled', 'filled'];

        $slots = [];
        for ($i = 1; $i <= $batch['quota']; $i++) {
            if ($i <= $batch['used']) {
                $slots[] = ['number' => $i, 'state' => $states[$i - 1], 'label' => $names[$i - 1]];
            } else {
                $slots[] = ['number' => $i, 'state' => 'empty', 'label' => 'Kosong'];
            }
        }

        if ($user) {
            // Contoh: pengguna yang login memegang slot 4.
            $slots[3] = [
                'number' => 4,
                'state' => 'mine',
                'label' => 'Anda',
                'progress' => 'Pengerjaan sketsa',
                'paid' => false,
            ];
        }

        return $slots;
    }

    public static function catalog(): array
    {
        return [
            ['name' => 'Lineart', 'description' => 'Sketsa bersih tanpa warna. Cocok untuk ikon, referensi, atau dilanjutkan sendiri.', 'price' => 75000, 'tags' => ['Bust', 'Half body', 'Full body']],
            ['name' => 'Colored', 'description' => 'Lineart dengan warna datar dan bayangan sederhana.', 'price' => 150000, 'tags' => ['Bust', 'Half body', 'Full body']],
            ['name' => 'Render / shading', 'description' => 'Pewarnaan penuh dengan shading dan pencahayaan detail.', 'price' => 275000, 'tags' => ['Half body', 'Full body']],
        ];
    }

    public static function artworks(): array
    {
        $titles = ['Karya contoh 1', 'Karya contoh 2', 'Karya contoh 3', 'Karya contoh 4', 'Karya contoh 5', 'Karya contoh 6'];

        return array_map(fn ($title) => ['title' => $title, 'image' => null], $titles);
    }
}
