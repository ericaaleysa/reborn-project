<?php

namespace App\Rules;

use App\Models\User;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Aturan username (lihat struktur-login-akun.md):
 * - 3 sampai 20 karakter: huruf, angka, garis bawah (otomatis menolak "@" / format email)
 * - nama yang dicadangkan tidak boleh dipakai
 * - unik tanpa membedakan huruf besar/kecil
 */
class ValidUsername implements ValidationRule
{
    /** "Anda", "Kosong", dan "Klien #n" dipakai sebagai label di slot batch. */
    public const RESERVED = ['anda', 'kosong', 'klien', 'admin', 'reborn'];

    public function __construct(private readonly ?int $ignoreUserId = null)
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $value = (string) $value;

        if (! preg_match('/^[A-Za-z0-9_]{3,20}$/', $value)) {
            $fail('Username harus 3 sampai 20 karakter: huruf, angka, dan garis bawah saja.');

            return;
        }

        if (in_array(strtolower($value), self::RESERVED, true)) {
            $fail('Username ini tidak tersedia.');

            return;
        }

        $taken = User::query()
            ->whereRaw('lower(username) = ?', [strtolower($value)])
            ->when($this->ignoreUserId, fn ($query, $id) => $query->where('id', '!=', $id))
            ->exists();

        if ($taken) {
            $fail('Username ini sudah dipakai.');
        }
    }
}
