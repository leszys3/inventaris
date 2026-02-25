<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogoutIfLeavingDashboard
{
    public function handle(Request $request, Closure $next)
    {
        // hanya berlaku kalau sudah login
        if (!Auth::check()) {
            return $next($request);
        }

        $role = Auth::user()->role ?? 'user';

        // hanya untuk admin/super_admin
        if (!in_array($role, ['admin', 'super_admin'])) {
            return $next($request);
        }

        // daftar route PUBLIC yang kalau diakses akan auto logout
        $publicRouteNames = [
            'home',
            'barang.public',
            'permohonan.create',
            'permohonan.store',
            'permohonan.cek',
            'permohonan.cek.proses',
            // kalau kamu punya route lain yang publik, tambahin di sini
        ];

        // kalau route sekarang adalah public -> logout
        if ($request->route() && in_array($request->route()->getName(), $publicRouteNames)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login');
        }

        return $next($request);
    }
}