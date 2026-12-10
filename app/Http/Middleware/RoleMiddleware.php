<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): mixed
    {
        if (!$request->user()) {
            return redirect()->route('login');
        }

        foreach ($roles as $role) {
            if ($request->user()->role === $role) {
                return $next($request);
            }
        }

        // Admin dapat semua
        if ($request->user()->isAdmin()) {
            return $next($request);
        }

        abort(403, 'Akses ditolak. Anda tidak memiliki peran yang sesuai.');
    }
}
