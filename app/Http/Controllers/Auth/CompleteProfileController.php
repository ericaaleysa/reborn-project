<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Rules\ValidUsername;
use App\Support\ValidationMessages;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * "Lengkapi akun": dipakai klien yang baru masuk lewat Google untuk memilih
 * username dan menyetujui ToS. Nama asli dari Google tidak pernah dipakai.
 */
class CompleteProfileController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        if (! $request->user()->needsProfileCompletion()) {
            return redirect('/');
        }

        return view('auth.complete-profile');
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user->needsProfileCompletion()) {
            return redirect('/');
        }

        $data = $request->validate([
            'username' => ['required', 'string', new ValidUsername($user->id)],
            'setuju_tos' => ['accepted'],
        ], ValidationMessages::messages(), ValidationMessages::attributes());

        $user->forceFill([
            'username' => $data['username'],
            'name' => $data['username'],
        ])->save();

        return redirect()->intended('/');
    }
}
