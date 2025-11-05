<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Import facade Auth
use Illuminate\Support\Facades\Validator; // Import facade Validator

class LoginController extends Controller
{
    /**
     * Menampilkan halaman/form login.
     */
    public function showLoginForm()
    {
        // Kembalikan view blade yang berisi form HTML
        // Lokasi file: resources/views/auth/login.blade.php
        return view('auth.login');
    }

   /**
     * Memproses data dari form login.
     */
    public function login(Request $request)
    {
        // 1. Validasi data - KITA GANTI 'email' JADI 'username'
        $credentials = $request->validate([
            'username' => 'required|string', // Ganti ini
            'password' => 'required|string',
        ]);

        // 2. Coba lakukan autentikasi (login)
        // Auth::attempt() akan otomatis mencocokkan 'username' dan 'password'
        if (Auth::attempt($credentials)) {
            
            $request->session()->regenerate();

            return redirect()->intended('/dashboard');
        }

        // 3. Jika autentikasi gagal
        // Kembalikan ke halaman login dengan pesan error
        // Kita kirim error dengan key 'username' agar ditangkap @error('username') di Blade
        return back()->withErrors([
            'username' => 'Username atau password yang Anda masukkan salah.',
        ])->withInput($request->only('username')); // Kembalikan input username
    }

    /**
     * Memproses logout pengguna.
     */
    public function logout(Request $request)
    {
        Auth::logout(); // Logout-kan pengguna

        $request->session()->invalidate(); // Matikan session

        $request->session()->regenerateToken(); // Buat ulang token CSRF

        // Redirect ke halaman yang diinginkan (misal: halaman login)
        return redirect('/login');
    }
}