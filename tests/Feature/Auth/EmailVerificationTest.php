<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    private function verificationUrl(User $user, ?string $hash = null): string
    {
        return URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
            'id' => $user->id,
            'hash' => $hash ?? sha1($user->getEmailForVerification()),
        ]);
    }

    public function test_halaman_verifikasi_tampil_untuk_akun_belum_terverifikasi(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)->get('/verifikasi-email')->assertOk()->assertSee($user->email);
    }

    public function test_tautan_verifikasi_valid_memverifikasi_email(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)->get($this->verificationUrl($user))->assertRedirect('/');

        $this->assertTrue($user->fresh()->hasVerifiedEmail());
    }

    public function test_hash_salah_tidak_memverifikasi(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)->get($this->verificationUrl($user, 'hash-salah'))->assertForbidden();

        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }

    public function test_kirim_ulang_tautan_verifikasi(): void
    {
        Notification::fake();
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)->post('/verifikasi-email/kirim-ulang')->assertSessionHas('status');

        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_halaman_yang_butuh_verifikasi_menolak_akun_belum_terverifikasi(): void
    {
        // Rute contoh: nanti form order memakai middleware yang sama.
        Route::middleware(['web', 'auth', 'verified'])->get('/_uji/butuh-verifikasi', fn () => 'ok');

        $this->actingAs(User::factory()->unverified()->create())
            ->get('/_uji/butuh-verifikasi')
            ->assertRedirect(route('verification.notice'));

        $this->actingAs(User::factory()->create())
            ->get('/_uji/butuh-verifikasi')
            ->assertOk();
    }
}
