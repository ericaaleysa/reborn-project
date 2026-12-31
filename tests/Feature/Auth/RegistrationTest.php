<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    private function validData(array $override = []): array
    {
        return array_merge([
            'username' => 'Moncrae_01',
            'email' => 'Klien@Example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'setuju_tos' => '1',
        ], $override);
    }

    public function test_halaman_daftar_tampil(): void
    {
        $this->get('/daftar')->assertOk()->assertSee('Buat akun');
    }

    public function test_daftar_membuat_akun_login_dan_kirim_email_verifikasi(): void
    {
        Notification::fake();

        $response = $this->post('/daftar', $this->validData());

        $response->assertRedirect(route('verification.notice'));
        $this->assertAuthenticated();

        $user = User::where('email', 'klien@example.com')->firstOrFail();
        $this->assertSame('Moncrae_01', $user->username);
        $this->assertSame('Moncrae_01', $user->name);
        $this->assertNull($user->email_verified_at);
        $this->assertFalse($user->is_admin);
        $this->assertNotSame('rahasia123', $user->password);

        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_tidak_bisa_menjadikan_diri_admin_lewat_input(): void
    {
        Notification::fake();

        $this->post('/daftar', $this->validData(['is_admin' => '1', 'dinonaktifkan_pada' => now()->toDateTimeString()]));

        $user = User::where('email', 'klien@example.com')->firstOrFail();
        $this->assertFalse($user->is_admin);
        $this->assertNull($user->dinonaktifkan_pada);
    }

    public function test_username_tidak_valid_ditolak(): void
    {
        Notification::fake();

        foreach (['ab', 'nama@email.com', 'pakai spasi', 'terlalu_panjang_sekali_21', 'Anda', 'KOSONG', 'klien', 'Admin', 'reborn'] as $username) {
            $this->post('/daftar', $this->validData(['username' => $username]))
                ->assertSessionHasErrors('username');
        }

        $this->assertSame(0, User::count());
    }

    public function test_username_unik_tanpa_membedakan_huruf_besar_kecil(): void
    {
        Notification::fake();
        User::factory()->create(['username' => 'Moncrae_01']);

        $this->post('/daftar', $this->validData(['username' => 'moncrae_01']))
            ->assertSessionHasErrors('username');
    }

    public function test_email_unik_dan_password_serta_tos_wajib(): void
    {
        Notification::fake();
        User::factory()->create(['email' => 'klien@example.com']);

        $this->post('/daftar', $this->validData())->assertSessionHasErrors('email');
        $this->post('/daftar', $this->validData(['email' => 'baru@example.com', 'password' => 'pendek', 'password_confirmation' => 'pendek']))
            ->assertSessionHasErrors('password');
        $this->post('/daftar', $this->validData(['email' => 'baru@example.com', 'password_confirmation' => 'beda']))
            ->assertSessionHasErrors('password');
        $this->post('/daftar', $this->validData(['email' => 'baru@example.com', 'setuju_tos' => null]))
            ->assertSessionHasErrors('setuju_tos');
    }

    public function test_yang_sudah_login_tidak_bisa_membuka_halaman_daftar(): void
    {
        $this->actingAs(User::factory()->create())->get('/daftar')->assertRedirect();
    }
}
