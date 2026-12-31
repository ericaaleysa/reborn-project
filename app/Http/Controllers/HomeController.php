<?php

namespace App\Http\Controllers;

use App\Support\SampleHomeData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        return view('home', [
            'batch' => SampleHomeData::batch(),
            'slots' => SampleHomeData::slots($request->user()),
            'banners' => $this->banners(),
            'artworks' => SampleHomeData::artworks(),
            'catalog' => SampleHomeData::catalog(),
            'isSample' => true,
        ]);
    }

    /**
     * Slide banner. Nanti diambil dari tabel `banners` (diatur di admin).
     * Slide kontak dibuat dari kontak yang diisi di config/.env; yang kosong dilewati.
     */
    private function banners(): array
    {
        $banners = [
            [
                'type' => 'update',
                'title' => 'Selamat datang di '.config('reborn.site_name'),
                'text' => 'Website komisi ilustrasi digital. Pantau status batch dan antrean di bawah.',
                'links' => [],
            ],
        ];

        $links = [];

        if ($whatsapp = preg_replace('/\D/', '', (string) config('reborn.whatsapp'))) {
            $links[] = ['label' => 'WhatsApp', 'url' => 'https://wa.me/'.$whatsapp];
        }
        if ($discord = config('reborn.discord_url')) {
            $links[] = ['label' => 'Discord', 'url' => $discord];
        }
        if ($email = config('reborn.contact_email')) {
            $links[] = ['label' => 'Email', 'url' => 'mailto:'.$email];
        }

        if ($links) {
            $banners[] = [
                'type' => 'kontak',
                'title' => 'Ada pertanyaan?',
                'text' => 'Hubungi lewat WhatsApp (kontak utama) atau Discord.',
                'links' => $links,
            ];
        }

        return $banners;
    }
}
