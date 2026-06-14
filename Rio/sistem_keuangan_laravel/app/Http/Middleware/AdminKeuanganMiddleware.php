<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminKeuanganMiddleware
{
    /**
     * Handle an incoming request.
     * Hanya mengizinkan pengguna dengan role admin_keuangan.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if (!Auth::user()->isAdminKeuangan()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')
                ->with('error', 'Akses ditolak. Halaman ini hanya untuk Admin Keuangan.');
        }

        return $next($request);
    }
}
