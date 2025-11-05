@extends('layouts.app')

{{-- Menyisipkan CSS khusus ke <head> di layout utama --}}
@push('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<style>
    body {
      background-color: #ffffff;
      min-height: 100vh;
    }
    .auth-wrapper {
      min-height: calc(100vh - 250px); /* Disesuaikan agar footer tidak tumpang tindih */
    }
    .auth-card {
      max-width: 420px;
      margin: auto;
      border-radius: 20px;
      background-color: #ffffff;
      box-shadow: 0 10px 30px rgba(0,0,0,0.08);
      animation: fadeInUp 0.5s ease;
    }
    .logo-img {
      height: 60px;
    }
    h4 {
      font-size: 2rem;
      font-weight: 700;
      color: #0d6efd;
    }
    .btn-info {
      background-color: #0dcaf0;
      border: none;
    }
    .btn-info:hover {
      background-color: #31d2f2;
      transform: scale(1.02);
    }
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    .btn-back {
      position: absolute;
      top: 150px; /* Disesuaikan agar di bawah navbar */
      left: 20px;
    }
</style>
@endpush

@section('title', 'Login - PandeglangTrip')

@section('content')
  <a href="{{ url('/') }}" class="btn btn-outline-secondary btn-sm btn-back d-none d-md-block">← Kembali ke Home</a>
  <div class="container auth-wrapper d-flex flex-column justify-content-center align-items-center text-center">
    <div class="mb-4">
      <img src="{{ asset('gambar/logo-badak.png') }}" class="logo-img mb-2" alt="logo">
      <h4 class="m-0">PandeglangTrip</h4>
    </div>
    <div class="card auth-card p-4 text-start">
      <h5 class="text-center fw-bold mb-1">Masuk Akun</h5>
      <p class="text-muted text-center small mb-3">Dapatkan kesenangan yang tak terlupakan bersama kami</p>

      {{-- Form ini akan dikirim ke LoginController@store --}}
      <form method="POST" action="{{ route('login') }}">
        @csrf
        
        <div class="mb-3">
          <label>Email Address</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
            {{-- Ganti 'username' menjadi 'email' agar sesuai dengan controller --}}
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus>
          </div>
          @error('email')
            <span class="invalid-feedback d-block" role="alert">
                <strong>{{ $message }}</strong>
            </span>
          @enderror
        </div>
        
        <div class="mb-3">
          <label>Password</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
          </div>
          @error('password')
            <span class="invalid-feedback d-block" role="alert">
                <strong>{{ $message }}</strong>
            </span>
          @enderror
        </div>
        
        <div class="mb-3 form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
            <label class="form-check-label" for="remember">
                Remember Me
            </label>
        </div>
        
        <button type="submit" class="btn btn-info text-white w-100">Masuk Sekarang &rarr;</button>
      </form>
      <p class="mt-3 text-center small">Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a></p>
    </div>
  </div>
@endsection