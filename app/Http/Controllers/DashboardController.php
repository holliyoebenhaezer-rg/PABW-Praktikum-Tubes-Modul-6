<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard.
     */
    public function index()
    {
        // 'dashboard' ini akan mencari file di:
        // resources/views/dashboard.blade.php
        return view('dashboard');
    }
}