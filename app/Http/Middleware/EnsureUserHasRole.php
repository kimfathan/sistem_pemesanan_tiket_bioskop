<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware pembatas akses berdasarkan role.
 *
 * Cara pakai di routes/web.php:
 *   Route::middleware('role:admin')->group(function () { ... });
 *   Route::middleware('role:admin,kasir')->group(function () { ... });
 */
class EnsureUserHasRole
{
    /**
     * @param  string  ...$roles  daftar role yang boleh mengakses (dipisah tanda koma)
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        // Guest (belum login) -> arahkan ke halaman login.
        if (! $user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Role user tidak termasuk daftar yang diizinkan -> tolak (403).
        if (! in_array($user->role, $roles, true)) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
