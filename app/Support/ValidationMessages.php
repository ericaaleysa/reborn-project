<?php

namespace App\Support;

/**
 * Pesan validasi berbahasa Indonesia, supaya tidak perlu menambah folder lang/.
 * Pakai: $request->validate($rules, ValidationMessages::messages(), ValidationMessages::attributes());
 */
class ValidationMessages
{
    public static function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'confirmed' => 'Konfirmasi :attribute tidak cocok.',
            'accepted' => ':attribute wajib disetujui.',
            'email' => 'Format :attribute tidak valid.',
            'max.string' => ':attribute maksimal :max karakter.',
            'min.string' => ':attribute minimal :min karakter.',
            'unique' => ':attribute ini sudah terdaftar.',
            'current_password' => 'Password saat ini salah.',
        ];
    }

    public static function attributes(): array
    {
        return [
            'username' => 'Username',
            'email' => 'Email',
            'password' => 'Password',
            'login' => 'Username atau email',
            'setuju_tos' => 'Syarat dan Ketentuan',
            'current_password' => 'Password saat ini',
        ];
    }
}
