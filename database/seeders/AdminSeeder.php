<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Membuat akun admin (pemilik web). Admin tidak dibuat lewat form daftar.
 * Isi di .env:  ADMIN_USERNAME, ADMIN_EMAIL, ADMIN_PASSWORD
 * Jalankan:     php artisan db:seed --class=AdminSeeder
 */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');
        $username = env('ADMIN_USERNAME', 'pemilik');

        if (! $email || ! $password) {
            $this->command?->error('Isi ADMIN_EMAIL dan ADMIN_PASSWORD di .env dulu.');

            return;
        }

        $admin = User::firstOrNew(['email' => strtolower($email)]);
        $admin->forceFill([
            'name' => $username,
            'username' => $username,
            'password' => Hash::make($password),
            'email_verified_at' => now(),
            'is_admin' => true,
        ])->save();

        $this->command?->info("Admin siap: {$admin->email}");
    }
}
