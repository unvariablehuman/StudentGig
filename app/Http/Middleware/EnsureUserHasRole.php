<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware role: membatasi route hanya untuk role tertentu.
 * Pemakaian: ->middleware(['auth', 'role:mahasiswa'])
 * User dengan role lain diarahkan ke dashboard miliknya sendiri.
 */
class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        if ($user->role !== $role) {
            return redirect()->route($user->dashboardRoute());
        }

        return $next($request);
    }
}
