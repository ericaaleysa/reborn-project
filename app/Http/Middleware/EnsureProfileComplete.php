<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Akun Google baru belum punya username. Selama belum dilengkapi,
 * semua halaman diarahkan ke "Lengkapi akun" (kecuali Keluar).
 */
class EnsureProfileComplete
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user
            && $user->needsProfileCompletion()
            && ! $request->routeIs('complete-profile', 'complete-profile.store', 'logout')) {
            return redirect()->route('complete-profile');
        }

        return $next($request);
    }
}
