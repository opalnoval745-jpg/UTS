<?php

namespace App\Http\Controllers;

use App\Models\Biodata;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman form login.
     */
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /**
     * Proses autentikasi menggunakan email atau NIM.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Email atau NIM wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $login = trim($credentials['login']);
        $email = filter_var($login, FILTER_VALIDATE_EMAIL)
            ? $login
            : Biodata::with('user')->where('nim', $login)->first()?->user?->email;

        $authenticated = $email && Auth::attempt([
            'email' => $email,
            'password' => $credentials['password'],
        ], $request->boolean('remember'));

        if (! $authenticated) {
            throw ValidationException::withMessages([
                'login' => 'Email/NIM atau password yang Anda masukkan tidak sesuai.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()
            ->intended(route('biodata.index'))
            ->with('success', 'Selamat datang, '.Auth::user()->name.'!');
    }

    /**
     * Keluarkan pengguna dan hapus session aktif.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Anda telah keluar dari portal.');
    }
}
