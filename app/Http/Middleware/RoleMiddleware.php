<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // kalau belum login, arahkan ke login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $userRole = Auth::user()->role ?? '';

        // normalisasi (biar aman kalau ada dash/underscore/case)
        $userRole = strtolower(str_replace('-', '_', trim($userRole)));

        $allowed = array_map(function ($r) {
            return strtolower(str_replace('-', '_', trim($r)));
        }, $roles);

        if (!in_array($userRole, $allowed, true)) {
            abort(403, 'user does not have');
        }

        return $next($request);
    }
}