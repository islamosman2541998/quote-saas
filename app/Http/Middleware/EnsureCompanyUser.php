<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Blocks Super Admin from the company-side UI. Today this is already
 * incidentally true — the super-admin account holds no Spatie role/permission
 * under any team, so every policy check in Company\* controllers already
 * evaluates false — but that's an accident of "super admin has zero
 * permissions" rather than a deliberate boundary. This makes it explicit so
 * it can't silently become exploitable if a future change ever grants that
 * account a permission or role for convenience.
 */
class EnsureCompanyUser
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->is_super_admin) {
            abort(403);
        }

        return $next($request);
    }
}
