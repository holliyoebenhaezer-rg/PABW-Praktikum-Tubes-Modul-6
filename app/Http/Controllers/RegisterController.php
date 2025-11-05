<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; // Pastikan model User di-import
use Illuminate\Support\Facades\Hash; // Untuk enkripsi password
use Illuminate\Support\Facades\Auth; // Untuk login otomatis
use Illuminate\Support\Facades\Validator; // Untuk validasi data

class RegisterController extends Controller
{
    /**
     * Menampilkan halaman/form registrasi.
     */
    public function showRegistrationForm()
    {
        // Kembalikan view blade yang berisi form HTML
        // Lokasi file: resources/views/auth/register.blade.php
        return view('auth.register');
    }

   /**
     * Memproses data dari form registrasi.
     */
    public function register(Request $request)
    {
        // 1. Validasi data - KITA UBAH 'name' JADI 'username'
        $validator = Validator::make($request->all(), [
            'username' => 'required|string|max:255|unique:users', // 'unique:users' cek ke tabel users
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed', // 'confirmed' mencocokkan dgn password_confirmation
        ]);

        if ($validator->fails()) {
            return redirect('register')
                        ->withErrors($validator)
                        ->withInput();
        }

        // 2. Buat pengguna baru - KITA UBAH 'name' JADI 'username'
        $user = User::create([
            'username' => $request->username, // Ganti ini
            'email' => $request->email,
            'password' => Hash::make($request->password),
            // 'name' kita hapus, KECUALI database Anda punya 'name' dan 'username'
        ]);

        Auth::login($user);

        return redirect('/dashboard')->with('success', 'Registrasi berhasil! Selamat datang.');
    }
}