<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Tampilkan formulir login (Identik dengan Web P4).
     */
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    /**
     * Proses autentikasi login pengguna (Admin atau Staff).
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username atau email wajib diisi.',
            'password.required' => 'Password akun wajib diisi.',
        ]);

        $loginInput = $credentials['username'];
        $password = $credentials['password'];
        $remember = $request->boolean('remember');

        // Dukungan login menggunakan username atau email
        $isEmail = filter_var($loginInput, FILTER_VALIDATE_EMAIL);
        $attemptField = $isEmail ? 'email' : 'username';

        if (Auth::attempt([$attemptField => $loginInput, 'password' => $password], $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();
            $roleLabel = $user->role === 'admin' ? 'Administrator' : 'Staff Toko';

            return redirect()->intended(route('dashboard'))
                ->with('success', "Selamat datang kembali, {$user->name} ({$roleLabel})!");
        }

        return back()
            ->withInput($request->only('username', 'remember'))
            ->withErrors([
                'username' => 'Kredensial tidak cocok. Silakan periksa kembali username dan password Anda.',
            ]);
    }

    /**
     * Proses logout dari sistem.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda telah berhasil keluar dari sistem inventaris.');
    }
}
