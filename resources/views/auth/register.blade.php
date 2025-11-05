<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Register - PandeglangTrip</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #ffffff;
      min-height: 100vh;
    }
    .auth-wrapper {
      min-height: 100vh;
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
      top: 20px;
      left: 20px;
    }
  </style>
</head>
<body>
  
  <a href="{{ url('/') }}" class="btn btn-outline-secondary btn-sm btn-back">← Kembali</a>

  <div class="container auth-wrapper d-flex flex-column justify-content-center align-items-center text-center">
    <div class="mb-4">
      <img src="{{ asset('gambar/logo-badak.png') }}" class="logo-img mb-2" alt="logo">
      <h4 class="m-0">PandeglangTrip</h4>
    </div>
    <div class="card auth-card p-4 text-start">
      <h5 class="text-center fw-bold mb-1">Daftar Akun</h5>
      <p class="text-muted text-center small mb-3">Bergabung dan nikmati liburan impian di Pandeglang</p>
      
      @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('register') }}">
        @csrf <div class="mb-3">
          <label>Username</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
            <input type="text" name="username" class="form-control" value="{{ old('username') }}" required>
          </div>
        </div>
        <div class="mb-3">
          <label>Email</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
          </div>
        </div>
        <div class="mb-3">
          <label>Password</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
            <input type="password" name="password" class="form-control" required>
          </div>
        </div>

        <div class="mb-3">
          <label>Confirm Password</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
            <input type="password" name="password_confirmation" class="form-control" required>
          </div>
        </div>

        <button type="submit" class="btn btn-info text-white w-100">Daftar Sekarang</button>
      </form>
      <p class="mt-3 text-center small">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>
    </div>
  </div>
</body>
</html>