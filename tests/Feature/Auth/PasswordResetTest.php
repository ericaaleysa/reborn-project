<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_tautan_reset_dikirim_dan_jawabannya_sama_untuk_email_tak_dikenal(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $status = 'Jika email itu terdaftar, tautan untuk mengatur ulang password sudah dikirim.';

        $this->post('/lupa-password', ['email' => $user->email])->assertSessionHas('status', $status);
        $this->post('/lupa-password', ['email' => 'tidak.ada@example.com'])->assertSessionHas('status', $status);

        Notification::assertSentTo($user, ResetPassword::class);
        Notification::assertCount(1);
    }

    public function test_password_bisa_diatur_ulang_dengan_token_valid(): void
    {
        $user = User::factory()->create();
        $token = Password::createToken($user);

        $this->get("/reset-password/{$token}?email=".urlencode($user->email))->assertOk();

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ])->assertRedirect('/masuk');

        $this->assertTrue(Hash::check('passwordbaru123', $user->fresh()->password));
    }

    public function test_token_salah_ditolak(): void
    {
        $user = User::factory()->create();

        $this->post('/reset-password', [
            'token' => 'token-salah',
            'email' => $user->email,
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ])->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_akun_google_bisa_mengatur_password_lewat_reset(): void
    {
        $user = User::factory()->googleOnly()->create();
        $token = Password::createToken($user);

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ])->assertRedirect('/masuk');

        $this->assertTrue($user->fresh()->hasPassword());
    }
}
