<?php

namespace App\Http\Controllers;

use App\Rules\ValidUsername;
use App\Support\ValidationMessages;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function show(Request $request): View
    {
        return view('account.show', [
            'user' => $request->user(),
            'contactEmail' => config('reborn.contact_email'),
        ]);
    }

    public function updateUsername(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'username' => ['required', 'string', new ValidUsername($user->id)],
        ], ValidationMessages::messages(), ValidationMessages::attributes());

        $user->forceFill([
            'username' => $data['username'],
            'name' => $data['username'],
        ])->save();

        return back()->with('status', 'Username berhasil diubah.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $user = $request->user();

        // Akun yang hanya memakai Google belum punya password: tidak perlu password saat ini.
        $rules = [
            'password' => ['required', 'confirmed', Password::min(8)],
        ];

        if ($user->hasPassword()) {
            $rules['current_password'] = ['required', 'current_password'];
        }

        $data = $request->validate($rules, ValidationMessages::messages(), ValidationMessages::attributes());

        $user->forceFill(['password' => $data['password']])->save();

        return back()->with('status', 'Password berhasil disimpan.');
    }
}
