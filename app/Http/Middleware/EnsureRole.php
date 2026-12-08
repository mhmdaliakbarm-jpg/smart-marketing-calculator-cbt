<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Pembatas akses berdasarkan peran (multi-role).
 * Dipakai di route: ->middleware(EnsureRole::class . ':admin')
 * Bisa menerima beberapa peran: EnsureRole::class . ':admin,user'
 */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        // Belum login atau peran tidak ada di daftar -> tolak (403)
        if (! $user || ! in_array($user->role, $roles, true)) {
            abort(403, 'Kamu tidak punya akses ke halaman ini.');
        }

        return $next($request);
    }
}
