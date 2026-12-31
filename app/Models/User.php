<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    /**
     * is_admin dan dinonaktifkan_pada sengaja TIDAK mass-assignable,
     * supaya tidak bisa diubah lewat input form.
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'google_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'google_id',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'dinonaktifkan_pada' => 'datetime',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNull('dinonaktifkan_pada');
    }

    public function isActive(): bool
    {
        return $this->dinonaktifkan_pada === null;
    }

    /** Akun yang hanya memakai Google belum punya password. */
    public function hasPassword(): bool
    {
        return ! empty($this->password);
    }

    /** Akun Google baru belum memilih username. */
    public function needsProfileCompletion(): bool
    {
        return $this->username === null;
    }
}
