<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Support\ValidationMessages;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    private const MAX_ATTEMPTS = 5;

    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], ValidationMessages::messages(), ValidationMessages::attributes());

        $login = Str::lower(trim($request->input('login')));
        $throttleKey = sha1($login.'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'login' => "Terlalu banyak percobaan. Coba lagi dalam {$seconds} detik.",
            ]);
        }

        $isEmail = filter_var($login, FILTER_VALIDATE_EMAIL) !== false;

        // Akun admin TIDAK boleh masuk lewat sini: admin wajib lewat /admin/login
        // supaya autentikasi dua langkah (2FA) tidak bisa dilewati.
        // Akun yang dinonaktifkan juga ditolak.
        $credentials = [
            'password' => $request->input('password'),
            fn (Builder $query) => $query
                ->when(
                    $isEmail,
                    fn (Builder $q) => $q->where('email', $login),
                    fn (Builder $q) => $q->whereRaw('lower(username) = ?', [$login]),
                )
                ->where('is_admin', false)
                ->whereNull('dinonaktifkan_pada'),
        ];

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, 60);

            throw ValidationException::withMessages([
                'login' => 'Username/email atau password salah.',
            ]);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();

        return redirect()->intended('/');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
