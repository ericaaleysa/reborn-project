<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Mulai dari kondisi bersih: tanpa kontak, jadi hanya satu slide banner.
        config([
            'reborn.whatsapp' => null,
            'reborn.discord_url' => null,
            'reborn.contact_email' => null,
        ]);
    }

    public function test_beranda_tampil_dan_bukan_template_bawaan_laravel(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee(config('reborn.site_name'))
            ->assertSee('Batch dan antrean')
            ->assertSee('Jenis komisi')
            ->assertSee('Cara pesan')
            ->assertDontSee('Laravel has an incredibly rich ecosystem');
    }

    public function test_tamu_melihat_tautan_masuk_dan_daftar(): void
    {
        $this->get('/')
            ->assertSee(route('login'), false)
            ->assertSee(route('register'), false)
            ->assertDontSee('Keluar');
    }

    public function test_pengguna_login_melihat_username_dan_tombol_keluar(): void
    {
        $user = User::factory()->create(['username' => 'moncrae_01']);

        $this->actingAs($user)->get('/')
            ->assertOk()
            ->assertSee('moncrae_01')
            ->assertSee(route('logout'), false)
            ->assertDontSee(route('register'), false);
    }

    public function test_slot_milik_pengguna_tampil_anda_dengan_progres_dan_status_bayar(): void
    {
        $this->actingAs(User::factory()->create())->get('/')
            ->assertSee('Anda')
            ->assertSee('Pengerjaan sketsa')
            ->assertSee('Belum dibayar');
    }

    public function test_tamu_tidak_melihat_slot_anda_maupun_progres(): void
    {
        $this->get('/')
            ->assertDontSee('Pengerjaan sketsa')
            ->assertDontSee('Belum dibayar');
    }

    public function test_batch_tutup_menonaktifkan_tombol_pesan(): void
    {
        config(['reborn.sample.batch_status' => 'closed']);

        $this->get('/')
            ->assertSee('Komisi TUTUP')
            ->assertSee('Batch tutup')
            ->assertDontSee('Pesan sekarang');
    }

    public function test_batch_buka_menampilkan_tombol_pesan(): void
    {
        $this->get('/')
            ->assertSee('Komisi BUKA')
            ->assertSee('Pesan sekarang');
    }

    public function test_banner_satu_slide_tanpa_panah_dan_titik(): void
    {
        $this->get('/')
            ->assertSee('data-slider-track', false)
            ->assertDontSee('data-slider-next', false)
            ->assertDontSee('data-slider-dot', false);
    }

    public function test_banner_beberapa_slide_punya_panah_titik_dan_tautan_kontak(): void
    {
        config([
            'reborn.whatsapp' => '+62 812-3456-7890',
            'reborn.discord_url' => 'https://discord.gg/contoh',
        ]);

        $this->get('/')
            ->assertSee('data-slider-prev', false)
            ->assertSee('data-slider-next', false)
            ->assertSee('data-slider-dot="1"', false)
            ->assertSee('https://wa.me/6281234567890', false)
            ->assertSee('https://discord.gg/contoh', false);
    }

    public function test_tautan_tentang_dan_blog_hanya_muncul_jika_halamannya_ada(): void
    {
        $this->get('/')->assertDontSee('>Tentang<', false)->assertDontSee('>Blog<', false);

        \Illuminate\Support\Facades\Route::middleware('web')->get('/tentang', fn () => 'tentang')->name('about');
        \Illuminate\Support\Facades\Route::middleware('web')->get('/blog', fn () => 'blog')->name('blog');
        app('router')->getRoutes()->refreshNameLookups();

        $this->get('/')->assertSee('>Tentang<', false)->assertSee('>Blog<', false);
    }
}
