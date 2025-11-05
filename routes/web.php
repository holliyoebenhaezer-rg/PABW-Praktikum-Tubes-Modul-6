<?php
use App\Http\Controllers\RegisterController;


// Rute untuk menampilkan form registrasi (method GET)
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');

// Rute untuk memproses data registrasi (method POST)
Route::post('/register', [RegisterController::class, 'register']);
use App\Http\Controllers\LoginController;

// Rute untuk menampilkan form login (method GET)
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');

// Rute untuk memproses data login (method POST)
Route::post('/login', [LoginController::class, 'login']);

// Rute untuk logout (method POST, ini lebih aman daripada GET)
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingController;

// ... Rute publik Anda (login, register, home) ada di sini ...
Route::get('/', function () {
    return redirect('/login');
});
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);


// --- MULAI AREA KHUSUS MEMBER ---
// Semua rute di dalam grup ini otomatis dilindungi oleh middleware 'auth'
Route::middleware(['auth'])->group(function () {
    
    // Rute Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Rute Profil
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Rute Settings
    Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');

    // Rute Logout (sebaiknya juga ada di sini agar hanya bisa diakses oleh yang sudah login)
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

});
// --- AKHIR AREA KHUSUS MEMBER ---
// Tambahkan ini di bagian atas routes/web.php

// ... (kode rute login/register Anda) ...

// Pastikan rute dashboard ini ada di dalam grup middleware 'auth'
Route::middleware(['auth'])->group(function () {
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    
    // ... (rute lain yang terproteksi) ...
});