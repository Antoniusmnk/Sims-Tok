<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function landing(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->dashboardRouteName());
        }

        return view('umum.halaman-utama');
    }

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->dashboardRouteName());
        }

        return view('umum.masuk');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'kata_sandi' => ['required', 'string'],
        ], [
            'login.required' => 'Email atau username wajib diisi.',
            'kata_sandi.required' => 'Kata sandi wajib diisi.',
        ]);

        $identifier = trim($credentials['login']);

        $pengguna = Pengguna::where('username', $identifier)
            ->orWhere('email', $identifier)
            ->first();

        if (! $pengguna || ! Hash::check($credentials['kata_sandi'], $pengguna->kata_sandi)) {
            return back()
                ->withInput($request->only('login'))
                ->withErrors(['login' => 'Email/username atau kata sandi tidak sesuai.']);
        }

        if ($pengguna->status !== 'Aktif') {
            return back()
                ->withInput($request->only('login'))
                ->withErrors(['login' => 'Akun Anda sedang dinonaktifkan. Hubungi administrator.']);
        }

        Auth::login($pengguna);
        $request->session()->regenerate();

        AuditLogger::catat($pengguna, 'Masuk ke sistem', $pengguna->username);

        return redirect()->intended(route($pengguna->dashboardRouteName()));
    }

    public function logout(Request $request): RedirectResponse
    {
        /** @var Pengguna|null $pengguna */
        $pengguna = Auth::user();

        if ($pengguna) {
            AuditLogger::catat($pengguna, 'Keluar dari sistem', $pengguna->username);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
