<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Auth\CompleteProfileController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Middleware\EnsureProfileComplete;
use Illuminate\Support\Facades\Route;

// Tambahkan di routes/web.php:  require __DIR__.'/auth.php';

Route::middleware('guest')->group(function () {
    Route::get('/daftar', [RegisterController::class, 'create'])->name('register');
    Route::post('/daftar', [RegisterController::class, 'store'])->middleware('throttle:10,1');

    // Nama rute "login" dipakai middleware auth untuk mengarahkan tamu.
    Route::get('/masuk', [LoginController::class, 'create'])->name('login');
    Route::post('/masuk', [LoginController::class, 'store']);

    Route::get('/masuk/google', [GoogleController::class, 'redirect'])->name('google.redirect');
    Route::get('/masuk/google/callback', [GoogleController::class, 'callback'])->name('google.callback');

    Route::get('/lupa-password', [PasswordResetController::class, 'requestForm'])->name('password.request');
    Route::post('/lupa-password', [PasswordResetController::class, 'sendLink'])
        ->middleware('throttle:5,1')
        ->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'resetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/verifikasi-email', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/verifikasi-email/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware('signed')
        ->name('verification.verify');
    Route::post('/verifikasi-email/kirim-ulang', [EmailVerificationController::class, 'send'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('/lengkapi-akun', [CompleteProfileController::class, 'create'])->name('complete-profile');
    Route::post('/lengkapi-akun', [CompleteProfileController::class, 'store'])->name('complete-profile.store');

    Route::middleware(EnsureProfileComplete::class)->group(function () {
        Route::get('/akun', [AccountController::class, 'show'])->name('account');
        Route::patch('/akun/username', [AccountController::class, 'updateUsername'])->name('account.username');
        Route::put('/akun/password', [AccountController::class, 'updatePassword'])->name('account.password');
    });
});
