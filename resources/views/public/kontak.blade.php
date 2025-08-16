@extends('layouts.layout')

@include('partials.accessibility')

@section('content')
<style>
  .spinner-border {
    width: 3rem;
    height: 3rem;
  }
  
  @keyframes zoomIn {
    0% { transform: scale(0.9); opacity: 0; }
    100% { transform: scale(1); opacity: 1; }
  }

  .contact-container {
    display: flex;
    flex-wrap: nowrap;
    justify-content: center;
    gap: 30px;
    width: 90%;
    max-width: 1000px;
    margin: 50px auto 10px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #0d3b99;
  }

  .contact-card,
  .side-image-wrapper {
    flex: 1 1 50%;
    border-radius: 20px;
    display: flex;
    justify-content: center;
    align-items: center;
    min-width: 300px;
  }

  .contact-card {
    background: #f0f5ff;
    padding: 40px 30px;
    flex-direction: column;
    box-shadow: 0 16px 36px rgba(13, 71, 161, 0.25);
    animation: zoomIn 1s ease forwards;
    display: flex;
  }

  .contact-card h2 {
    font-size: 2rem;
    font-weight: 700;
    text-align: center;
    margin-bottom: 30px;
    width: 100%;
  }

  .contact-card form {
    width: 100%;
  }

  .contact-card label {
    display: block;
    font-weight: 700;
    margin-bottom: 8px;
    text-align: left;
  }

  .contact-card input,
  .contact-card textarea {
    width: 100%;
    padding: 12px 18px;
    border-radius: 16px;
    border: 2px solid #a8c0ff;
    margin-bottom: 10px;
    font-size: 1rem;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
  }

  .contact-card input:focus,
  .contact-card textarea:focus {
    border-color: #0d47a1;
    box-shadow: 0 0 12px rgba(13, 71, 161, 0.5);
    outline: none;
  }

  .contact-card .text-danger {
    color: #e53935;
    font-size: 0.9rem;
    margin-top: -5px;
    margin-bottom: 10px;
    font-weight: 600;
  }

  .contact-card button {
    background-color: #0d47a1;
    color: #fff;
    padding: 10px 0;
    border: none;
    border-radius: 20px;
    font-weight: 700;
    font-size: 1rem;
    cursor: pointer;
    width: 160px;
    margin: 20px auto 0;
    display: block;
    animation: zoomIn 1s ease forwards;
  }

  .contact-card button:hover {
    background-color: #08306b;
    transform: scale(1.08) translateY(-2px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
  }

  .side-image-wrapper {
    background: #e3f2fd;
    padding: 0;
  }

  .side-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 20px;
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
    animation: zoomIn 1s ease forwards;
  }

  @media (max-width: 768px) {
    .contact-container {
      flex-direction: column-reverse;
    }

    .contact-card,
    .side-image-wrapper {
      flex: 1 1 100%;
    }

    .side-image {
      height: 250px;
    }

    .contact-card {
      padding: 30px 20px;
    }

    .contact-card h2 {
      font-size: 1.6rem;
      margin-bottom: 20px;
    }
  }

  .map-section {
    width: 90%;
    max-width: 1000px;
    margin: 30px auto;
    text-align: center;
  }

  .map-section h4 {
    font-weight: bold;
    color: #0d47a1;
    margin-bottom: 20px;
  }

  .map-section iframe {
    width: 100%;
    height: 400px;
    border-radius: 16px;
    border: none;
    margin-bottom: 25px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
  }

  .map-section img {
    width: 100%;
    height: 300px;
    object-fit: cover;
    border-radius: 16px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    margin-bottom: 15px;
  }

  @media (max-width: 768px) {
    .map-section iframe {
      height: 300px;
    }

    .map-section img {
      height: 220px;
    }
  }
</style>

{{-- Form & Gambar --}}
<div class="contact-container">
  <div class="contact-card">
    <h2>Kontak Kami</h2>

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('kontak.kirim') }}" method="POST" enctype="multipart/form-data">
      @csrf

      <label for="name">Nama:</label>
      <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap">
      @error('name') <div class="text-danger">{{ $message }}</div> @enderror

      <label for="email">Email:</label>
      <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="contoh@email.com">
      @error('email') <div class="text-danger">{{ $message }}</div> @enderror

      <label for="message">Pesan:</label>
      <textarea name="message" id="message" rows="5" placeholder="Tulis pesanmu di sini...">{{ old('message') }}</textarea>
      @error('message') <div class="text-danger">{{ $message }}</div> @enderror

      <button type="submit">Kirim</button>
    </form>
  </div>

  <div class="side-image-wrapper">
    <img src="{{ asset('uploads/images/pertanyaan.png') }}"
         alt="Pertanyaan"
         class="side-image"
         draggable="false"
         onerror="this.src='https://via.placeholder.com/400x250?text=Gambar+tidak+ada'">
  </div>
</div>


{{-- Map Section --}}
<div class="container text-center my-4" style="max-width: 1000px;">
  <h4 style="font-weight: bold; color: #0d47a1;" class="mb-4">Lokasi Kantor Kami</h4>

  <div style="position: relative; width: 100%; height: 400px;">
    <!-- Loader -->
    <div id="loader-map" style="position:absolute;top:0;left:0;right:0;bottom:0;display:flex;justify-content:center;align-items:center;z-index:10;background:#f0f0f0;border-radius:16px;">
      <div class="spinner-border text-primary" role="status"></div>
    </div>

    <!-- Google Maps Embed -->
    <iframe
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.367211145822!2d106.63160007581374!3d-6.176375360490516!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f93de96e6b5d%3A0xdce6c20dca002d9d!2sJl.%20Nyimas%20Melati%20No.14%2C%20Sukarasa%2C%20Kec.%20Tangerang%2C%20Kota%20Tangerang%2C%20Banten%2015117!5e0!3m2!1sid!2sid!4v1710931270013!5m2!1sid!2sid"
      width="100%" height="400"
      style="border:0; border-radius:16px; box-shadow:0 8px 20px rgba(0,0,0,0.15);"
      allowfullscreen="" loading="lazy"
      onload="document.getElementById('loader-map').style.display='none';"
      onerror="document.getElementById('iframe-map').style.display='none';document.getElementById('fallback-map').style.display='block';"
      id="iframe-map">
    </iframe>

    <!-- Fallback Static Map -->
    <img id="fallback-map"
         src="https://maps.googleapis.com/maps/api/staticmap?center=-6.176375360490516,106.63160007581374&zoom=17&size=1000x400&maptype=roadmap&markers=color:red%7Clabel:A%7C-6.176375360490516,106.63160007581374&key=YOUR_API_KEY"
         alt="Peta Lokasi"
         style="display:none;width:100%;height:400px;border-radius:16px;box-shadow:0 8px 20px rgba(0,0,0,0.15);">
  </div>

  <p class="text-muted mb-2 mt-3">
    Jl. Nyimas Melati No.14, RT.003/RW.001, Sukarasa, Kec. Tangerang, Kota Tangerang, Banten 15117
  </p>

  <a href="https://goo.gl/maps/aP499xN19MFLQ7Q2A"
     target="_blank"
     class="btn btn-outline-primary rounded-pill px-4 shadow-sm">
    Lihat di Google Maps
  </a>
</div>

@endsection