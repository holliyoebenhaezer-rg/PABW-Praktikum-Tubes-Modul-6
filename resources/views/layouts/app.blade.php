<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    {{-- Judul halaman dinamis, default 'PandeglangTrip' --}}
    <title>@yield('title', 'PandeglangTrip')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    {{-- Jika Anda punya style.css, letakkan di public/style.css --}}
    {{-- <link rel="stylesheet" href="{{ asset('style.css') }}"> --}}
    
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- CSS tambahan untuk halaman auth (login/register) --}}
    @stack('styles')
</head>
<body>

    <div class="bg-light py-1 border-bottom d-none d-md-block">
      <div class="container d-flex justify-content-between small text-muted">
        <div>
          <span class="me-3">📍 Kab. Pandeglang, Banten</span>
          <span>🕗 Senin - Sabtu : 8.00 am - 7.00 pm</span>
        </div>
        <div>
          <span class="me-3">Bahasa</span>
          <a href="#" class="me-3">FAQ</a>
          <a href="#" class="me-3">Dukungan</a>
          
          {{-- Logika Auth Laravel menggantikan PHP native --}}
          @auth
            <span class="me-2">👋 Halo, {{ Auth::user()->name }}</span>
            
            {{-- Form Logout --}}
            <a href="{{ route('logout') }}" 
               class="btn btn-outline-danger btn-sm"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
               Logout
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
            
          @else
            <a href="{{ route('login') }}" class="me-2">Masuk/Daftar</a>
          @endauth

        </div>
      </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-white bg-white shadow-sm sticky-top">
      <div class="container">
        <a class="navbar-brand fw-bold text-info d-flex align-items-center" href="{{ url('/') }}">
          {{-- Gunakan helper 'asset' untuk memanggil gambar dari folder public --}}
          <img src="{{ asset('gambar/logo-badak.png') }}" alt="Logo" height="40" class="me-2">
          PandeglangTrip
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            {{-- Gunakan helper 'url' atau 'route' untuk link --}}
            <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Tentang Kami</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Destinasi</a></li>
            
            {{-- Jika sudah login, tampilkan menu dashboard/profile --}}
            @auth
              <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
              <li class="nav-item"><a class="nav-link" href="{{ route('profile') }}">Profile</a></li>
            @endauth
            
            <li class="nav-item"><a class="nav-link" href="#">Hubungi Kami</a></li>
          </ul>
        </div>
      </div>
    </nav>

    {{-- Konten Utama (seperti login.blade.php, register.blade.php akan dimuat di sini) --}}
    <main class="py-4">
        <div class="container">
            {{-- Tampilkan error validasi jika ada --}}
            @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif
            
            {{-- Ini adalah tempat konten halaman akan diisi --}}
            @yield('content')
        </div>
    </main>
    
    {{-- Footer --}}
    <footer class="bg-dark text-white text-center py-3 mt-5">
      <p class="mb-0">&copy; 2025 PandeglangTrip. Semua hak dilindungi.</p>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>