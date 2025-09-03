<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Menampilkan form login
    public function showLoginForm()
    {
        return view('auth.login'); // Pastikan file ini ada di resources/views/auth/login.blade.php
    }

    // Proses login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string',
            'password' => 'required|string',
        ]);

        // Cek apakah input adalah email atau username
        $loginType = filter_var($request->email, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        // Coba login dengan email atau username
        $credentials = [
            $loginType => $request->email,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Arahkan berdasarkan hak akses
            $user = Auth::user();
            if ($user->hak_akses === 'admin') {
                return redirect()->route('dashboard'); // atau route khusus admin
            } elseif ($user->hak_akses === 'petugas') {
                return redirect()->route('dashboard'); // atau route khusus petugas
            } else {
                Auth::logout();
                return redirect()->route('login')->withErrors(['email' => 'Hak akses tidak dikenali.']);
            }
        }

        return back()->withErrors([
            'email' => 'Email/Username atau password salah.',
        ]);
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
