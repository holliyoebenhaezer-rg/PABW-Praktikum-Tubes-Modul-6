@extends('layouts.app')

@section('title', 'Home - PandeglangTrip')

@section('content')
<section class="hero-section text-white d-flex align-items-center"
    {{-- Gunakan 'asset' untuk memanggil gambar background --}}
    style="background-image: url('{{ asset('gambar/gambar-home.png') }}'); background-size: cover; background-position: center; height: 85vh; margin-top: -24px;">
  <div class="container text-center">
    <p class="lead mb-1">Dapatkan kesenangan yang tak terlupakan bersama kami</p>
    <h1 class="display-4 fw-bold">Jelajahi Keindahan<br>kab.Pandeglang</h1>
    <div class="mt-4">
    </div>
  </div>
</section>

<div class="container bg-white py-3 px-4 rounded shadow position-relative" style="top: -40px; z-index: 10;">
  <form class="row g-2 align-items-center" method="GET" action="#">
    <div class="col-md">
      <select class="form-select">
        <option selected>Destinasi</option>
        <option>Ujung Kulon</option>
        <option>Pulau Umang</option>
      </select>
    </div>
    <div class="col-md">
      <select class="form-select">
        <option selected>Activity</option>
        <option>Snorkeling</option>
        <option>Hiking</option>
      </select>
    </div>
    <div class="col-md">
      <select class="form-select">
        <option selected>0 Hari - 6 Hari</option>
        <option>1 Hari</option>
        <option>2 Hari</option>
      </select>
    </div>
    <div class="col-md">
      <select class="form-select">
        <option selected>Rp 600.000 - Rp 1 jt</option>
        <option>Di bawah Rp 500.000</option>
      </select>
    </div>
    <div class="col-md-auto">
      <button type="submit" class="btn btn-info text-white px-4">Cari</button>
    </div>
  </form>
</div>
@endsection