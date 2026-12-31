<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use Tests\TestCase;

class GoogleLoginTest extends TestCase
{
    use RefreshDatabase;

    private function fakeGoogle(string $id, string $email, bool $emailVerified = true): void
    {
        $googleUser = (new SocialiteUser)
            ->map(['id' => $id, 'email' => $email, 'name' => 'Nama Asli Google'])
            ->setRaw(['email_verified' => $emailVerified]);

        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('user')->andReturn($googleUser);

        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);
    }

    public function test_pengguna_baru_dibuat_terverifikasi_tanpa_nama_asli_lalu_diarahkan_melengkapi_akun(): void
    {
        $this->fakeGoogle('g-1', 'Baru@Example.com');

        $this->get('/masuk/google/callback')->assertRedirect(route('complete-profile'));

        $user = User::where('email', 'baru@example.com')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertTrue($user->hasVerifiedEmail());
        $this->assertSame('g-1', $user->google_id);
        $this->assertNull($user->username);
        $this->assertNull($user->name, 'Nama asli dari Google tidak boleh disimpan.');
        $this->assertFalse($user->is_admin);
    }

    public function test_melengkapi_akun_menyimpan_username(): void
    {
        $user = User::factory()->googleOnly()->withoutUsername()->create();

        $this->actingAs($user)->post('/lengkapi-akun', ['username' => 'Pilihanku', 'setuju_tos' => '1'])
            ->assertRedirect('/');

        $this->assertSame('Pilihanku', $user->fresh()->username);
        $this->assertSame('Pilihanku', $user->fresh()->name);
    }

    public function test_melengkapi_akun_menolak_username_tercadangkan_dan_tos_wajib(): void
    {
        $user = User::factory()->googleOnly()->withoutUsername()->create();

        $this->actingAs($user)->post('/lengkapi-akun', ['username' => 'anda', 'setuju_tos' => '1'])
            ->assertSessionHasErrors('username');
        $this->actingAs($user)->post('/lengkapi-akun', ['username' => 'pilihanku'])
            ->assertSessionHasErrors('setuju_tos');

        $this->assertNull($user->fresh()->username);
    }

    public function test_akun_tanpa_username_diarahkan_ke_lengkapi_akun(): void
    {
        $user = User::factory()->googleOnly()->withoutUsername()->create();

        $this->actingAs($user)->get('/akun')->assertRedirect(route('complete-profile'));
    }

    public function test_pengguna_google_yang_sudah_lengkap_langsung_masuk(): void
    {
        $user = User::factory()->googleOnly('g-2')->create();
        $this->fakeGoogle('g-2', $user->email);

        $this->get('/masuk/google/callback')->assertRedirect('/');

        $this->assertAuthenticatedAs($user);
    }

    public function test_akun_lama_terverifikasi_ditautkan_ke_google(): void
    {
        $user = User::factory()->create(['email' => 'lama@example.com']);
        $this->fakeGoogle('g-3', 'lama@example.com');

        $this->get('/masuk/google/callback')->assertRedirect('/');

        $this->assertSame('g-3', $user->fresh()->google_id);
        $this->assertAuthenticatedAs($user);
    }

    public function test_akun_lama_belum_terverifikasi_tidak_ditautkan(): void
    {
        $user = User::factory()->unverified()->create(['email' => 'lama@example.com']);
        $this->fakeGoogle('g-4', 'lama@example.com');

        $this->get('/masuk/google/callback')->assertRedirect(route('login'));

        $this->assertNull($user->fresh()->google_id);
        $this->assertGuest();
    }

    public function test_admin_tidak_bisa_masuk_lewat_google(): void
    {
        $admin = User::factory()->admin()->create(['email' => 'pemilik@example.com']);
        $this->fakeGoogle('g-5', 'pemilik@example.com');

        $this->get('/masuk/google/callback')->assertRedirect(route('login'));

        $this->assertNull($admin->fresh()->google_id);
        $this->assertGuest();
    }

    public function test_akun_dinonaktifkan_tidak_bisa_masuk_lewat_google(): void
    {
        User::factory()->disabled()->create(['email' => 'off@example.com']);
        $this->fakeGoogle('g-6', 'off@example.com');

        $this->get('/masuk/google/callback')->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_email_google_belum_terverifikasi_ditolak(): void
    {
        $this->fakeGoogle('g-7', 'x@example.com', emailVerified: false);

        $this->get('/masuk/google/callback')->assertRedirect(route('login'));

        $this->assertGuest();
        $this->assertSame(0, User::count());
    }
}
