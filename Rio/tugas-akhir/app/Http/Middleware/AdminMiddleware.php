<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     * Hanya mengizinkan pengguna dengan role admin_pemasaran.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if (!Auth::user()->isAdminPemasaran()) {
            if (Auth::user()->isAdminKeuangan()) {
                return redirect()->route('dashboard')
                    ->with('error', 'Akses ditolak. Silakan gunakan panel keuangan.');
            }
            return redirect()->route('dashboard')
                ->with('error', 'Akses ditolak. Hanya admin pemasaran yang dapat mengakses halaman ini.');
        }

        return $next($request);
    }
}
