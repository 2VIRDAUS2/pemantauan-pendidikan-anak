<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! $request->user()) {
            abort(403, 'Unauthorized.');
        }

        // Admin adalah superuser untuk area lain. Khusus pengajuan izin,
        // pembatasan dilakukan di controller/request Orang Tua.
        if ($request->user()->isAdmin()) {
            return $next($request);
        }

        $userRole = $request->user()->role;

        foreach ($roles as $role) {
            if ($userRole->value === $role) {
                return $next($request);
            }
        }

        abort(403, 'Anda tidak memiliki akses ke halaman ini.');
    }
}
