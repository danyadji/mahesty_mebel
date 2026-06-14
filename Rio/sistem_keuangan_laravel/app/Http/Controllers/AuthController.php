<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return $this->redirectByRole(Auth::user());
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    /**
     * Redirect pengguna berdasarkan role RBAC.
     */
    private function redirectByRole($user)
    {
        if ($user->isAdminKeuangan()) {
            return redirect()->route('dashboard')
                ->with('success', 'Selamat datang, Admin Keuangan!');
        }

        if ($user->isAdminPemasaran()) {
            // Arahkan ke aplikasi e-commerce
            return redirect()->away(config('app.ecommerce_url', 'http://localhost:8000') . '/admin')
                ->with('success', 'Selamat datang, Admin Pemasaran!');
        }

        // Role 'user' (pelanggan) → arahkan ke e-commerce
        return redirect()->away(config('app.ecommerce_url', 'http://localhost:8000'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
