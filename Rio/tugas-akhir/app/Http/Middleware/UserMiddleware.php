<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class UserMiddleware
{
    /**
     * Handle an incoming request.
     * Hanya mengizinkan pengguna dengan role user (pelanggan).
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if (!Auth::user()->isUser()) {
            if (Auth::user()->isAdminPemasaran()) {
                return redirect()->route('admin.index')
                    ->with('error', 'Anda telah login sebagai admin pemasaran.');
            }
            if (Auth::user()->isAdminKeuangan()) {
                return redirect()->route('dashboard')
                    ->with('error', 'Anda telah login sebagai admin keuangan.');
            }
        }

        return $next($request);
    }
}
