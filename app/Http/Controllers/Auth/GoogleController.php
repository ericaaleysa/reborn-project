<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

/**
 * Login dengan Google (lihat struktur-login-akun.md).
 * - Hanya email dari Google yang dipakai; nama asli Google tidak disimpan.
 * - Akun lama ditautkan hanya jika emailnya sudah terverifikasi.
 * - Admin tidak boleh memakai login Google (wajib lewat /admin/login dengan 2FA).
 */
class GoogleController extends Controller
{
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        try {
            $google = Socialite::driver('google')->user();
        } catch (Throwable $e) {
            report($e);

            return $this->fail('Login dengan Google gagal atau dibatalkan. Coba lagi.');
        }

        $email = Str::lower((string) $google->getEmail());
        $emailVerified = (bool) ($google->user['email_verified'] ?? false);

        if ($email === '' || ! $emailVerified) {
            return $this->fail('Email Google-mu belum terverifikasi, jadi tidak bisa dipakai untuk masuk.');
        }

        $user = User::where('google_id', $google->getId())->first();

        if (! $user) {
            $user = User::where('email', $email)->first();

            if ($user) {
                // Jangan menautkan ke akun yang emailnya belum terverifikasi:
                // bisa saja didaftarkan orang lain memakai email ini.
                if (! $user->hasVerifiedEmail()) {
                    return $this->fail('Email ini sudah terdaftar tetapi belum diverifikasi. Verifikasi lewat email dulu, lalu masuk.');
                }

                if ($this->isBlocked($user)) {
                    return $this->fail('Akun ini tidak bisa masuk lewat Google.');
                }

                $user->forceFill(['google_id' => $google->getId()])->save();
            } else {
                $user = new User;
                $user->forceFill([
                    'email' => $email,
                    'google_id' => $google->getId(),
                    'email_verified_at' => now(),
                ])->save();
            }
        }

        if ($this->isBlocked($user)) {
            return $this->fail('Akun ini tidak bisa masuk lewat Google.');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return $user->needsProfileCompletion()
            ? redirect()->route('complete-profile')
            : redirect()->intended('/');
    }

    private function isBlocked(User $user): bool
    {
        return $user->is_admin || ! $user->isActive();
    }

    private function fail(string $message): RedirectResponse
    {
        return redirect()->route('login')->withErrors(['login' => $message]);
    }
}
