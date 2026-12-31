<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_masuk_tampil(): void
    {
        $this->get('/masuk')->assertOk()->assertSee('Masuk');
    }

    public function test_masuk_dengan_username_tanpa_membedakan_huruf_besar_kecil(): void
    {
        $user = User::factory()->create(['username' => 'Moncrae_01']);

        $this->post('/masuk', ['login' => 'moncrae_01', 'password' => 'password'])->assertRedirect('/');

        $this->assertAuthenticatedAs($user);
    }

    public function test_masuk_dengan_email(): void
    {
        $user = User::factory()->create(['email' => 'klien@example.com']);

        $this->post('/masuk', ['login' => 'KLIEN@example.com', 'password' => 'password'])->assertRedirect('/');

        $this->assertAuthenticatedAs($user);
    }

    public function test_password_salah_ditolak(): void
    {
        $user = User::factory()->create();

        $this->post('/masuk', ['login' => $user->username, 'password' => 'salah'])
            ->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_admin_tidak_bisa_masuk_lewat_halaman_klien(): void
    {
        $admin = User::factory()->admin()->create();

        $this->post('/masuk', ['login' => $admin->username, 'password' => 'password'])
            ->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_akun_dinonaktifkan_tidak_bisa_masuk(): void
    {
        $user = User::factory()->disabled()->create();

        $this->post('/masuk', ['login' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_akun_google_tanpa_password_tidak_bisa_masuk_dengan_password_kosong(): void
    {
        $user = User::factory()->googleOnly()->create();

        $this->post('/masuk', ['login' => $user->email, 'password' => 'apa-saja'])
            ->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_dibatasi_setelah_lima_percobaan_gagal(): void
    {
        $user = User::factory()->create();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/masuk', ['login' => $user->username, 'password' => 'salah']);
        }

        // Percobaan ke-6 ditolak walau passwordnya benar.
        $this->post('/masuk', ['login' => $user->username, 'password' => 'password'])
            ->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_kembali_ke_halaman_tujuan_setelah_masuk(): void
    {
        $user = User::factory()->create();

        $this->get('/akun')->assertRedirect('/masuk');

        $this->post('/masuk', ['login' => $user->username, 'password' => 'password'])
            ->assertRedirect('/akun');
    }

    public function test_keluar(): void
    {
        $this->actingAs(User::factory()->create())->post('/keluar')->assertRedirect('/');

        $this->assertGuest();
    }
}
