<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // PROSES LOGIN ADMIN
    public function login(Request $request)
    {
        // Validasi email dan password
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Memeriksa email dan password
        if (Auth::attempt($credentials)) {

            // Memperbarui session
            $request->session()->regenerate();

            // Masuk ke dashboard admin
            return redirect()->route('dashboard');
        }

        // Jika login gagal
        return back()->withErrors([
            'email' => 'Email atau password yang kamu masukkan salah.',
        ])->onlyInput('email');
    }

    // PROSES LOGOUT ADMIN
    public function logout(Request $request)
    {
        // Mengeluarkan akun admin
        Auth::logout();

        // Menghapus session login
        $request->session()->invalidate();

        // Membuat token keamanan baru
        $request->session()->regenerateToken();

        // Kembali ke halaman login admin
        return redirect()->route('login')
            ->with('success', 'Berhasil logout dari akun!');
    }
}
