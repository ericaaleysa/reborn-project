<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        $username = fake()->unique()->bothify('user_####??');

        return [
            'name' => $username,
            'username' => $username,
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'is_admin' => false,
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn () => ['email_verified_at' => null]);
    }

    public function admin(): static
    {
        return $this->state(fn () => ['is_admin' => true]);
    }

    public function disabled(): static
    {
        return $this->state(fn () => ['dinonaktifkan_pada' => now()]);
    }

    /** Akun yang hanya memakai Google: tanpa password. */
    public function googleOnly(string $googleId = 'google-123'): static
    {
        return $this->state(fn () => ['password' => null, 'google_id' => $googleId]);
    }

    /** Akun Google baru yang belum memilih username. */
    public function withoutUsername(): static
    {
        return $this->state(fn () => ['username' => null, 'name' => null]);
    }
}
