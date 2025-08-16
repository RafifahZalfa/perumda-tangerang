<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Perumda Pasar Kota Tangerang')</title>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"/>

  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      padding-top: 64px;
      background-color: #fefefe;
    }

    header {
      position: fixed;
      top: 0;
      width: 100%;
      background-color: #fff;
      z-index: 1000;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12);
    }

    .top-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 4px 16px;
      background-color: #3a6ea5;
      color: #fff;
      font-size: 0.78em;
      flex-wrap: nowrap;
      flex-direction: row;
      flex-shrink: 0;
    }

    .contact-info {
      display: flex;
      align-items: center;
      gap: 16px;
      flex: 1;
      min-width: 0;
      flex-wrap: wrap;
    }

    .contact-info i {
      margin-right: 6px;
      color: #f9d71c;
    }

    .social-icons-wrapper {
      display: flex;
      align-items: center;
      gap: 12px;
      flex-shrink: 0;
      flex-wrap: nowrap;
    }

    .social-icons {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .social-icons a {
      color: #fff;
      font-size: 18px;
      text-decoration: none;
    }

    .main-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 8px 16px;
      background-color: #fafafa;
      border-bottom: 1px solid #ddd;
      flex-wrap: wrap;
    }

    .logo img {
      max-height: 42px;
    }

    nav ul {
      list-style: none;
      margin: 0;
      padding: 0;
      display: flex;
      align-items: center;
    }

    nav ul li {
      margin-left: 20px;
      position: relative;
    }

    nav ul li a,
    .dropdown-toggle {
      text-decoration: none;
      color: #3a6ea5;
      font-weight: 600;
      padding: 8px 12px;
      border-radius: 6px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: space-between;
      font-size: 0.92em;
    }

    nav ul li a:hover,
    .dropdown-toggle:hover {
      background-color: #3a6ea5;
      color: #fff;
    }

    .dropdown-content {
      display: none;
      position: absolute;
      background-color: #fff;
      min-width: 180px;
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.12);
      border-radius: 6px;
      top: 100%;
      left: 0;
      z-index: 20;
      padding: 6px 0;
    }

    nav ul li:hover .dropdown-content {
      display: block;
    }

    .menu-toggle {
      display: none;
      flex-direction: column;
      width: 30px;
      height: 24px;
      cursor: pointer;
    }

    .menu-toggle span {
      display: block;
      height: 4px;
      background-color: #3a6ea5;
      border-radius: 2px;
      margin: 3px 0;
    }

    .dropdown-toggle i {
      display: none;
    }

    .profile-dropdown {
      position: relative;
      display: inline-block;
      margin-left: 8px;
    }

    .profile-dropdown img {
      width: 28px;
      height: 28px;
      border-radius: 50%;
      border: 2px solid #fff;
      object-fit: cover;
      cursor: pointer;
    }

    .profile-dropdown-menu {
      display: none;
      position: absolute;
      right: 0;
      top: 38px;
      background: #fff;
      list-style: none;
      box-shadow: 0 8px 16px rgba(0,0,0,0.15);
      border-radius: 8px;
      overflow: hidden;
      min-width: 160px;
      z-index: 999;
      padding: 6px 0;
    }

    .profile-dropdown-menu li a {
      padding: 8px 14px;
      display: block;
      color: #2e5a87;
      font-size: 12px;
      text-decoration: none;
    }

    .profile-dropdown-menu li a:hover {
      background: #f2f2f2;
      color: #2e5a87;
    }

    @media (max-width: 768px) {
      .menu-toggle {
        display: flex;
      }

      nav ul {
        display: none;
        flex-direction: column;
        width: 100%;
        position: absolute;
        top: 100%;
        left: 0;
        background-color: #fafafa;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        z-index: 999;
        max-height: 80vh;
        overflow-y: auto;
      }

      nav ul.show {
        display: flex;
      }

      nav ul li {
        width: 100%;
        margin: 0;
      }

      nav ul li a {
        padding: 14px;
        border-bottom: 1px solid #ddd;
      }

      .dropdown-toggle {
        display: flex;
        padding: 14px;
        color: #3a6ea5;
      }

      .dropdown-content {
        display: none !important;
        position: relative;
        width: 100%;
        box-shadow: none;
      }

      nav ul li.active .dropdown-content {
        display: block !important;
      }

      .dropdown-toggle i {
        display: none;
      }

      .top-bar {
        flex-wrap: nowrap;
        justify-content: space-between;
        gap: 8px;
      }

      .contact-info {
        flex-wrap: wrap;
        font-size: 0.75em;
      }

      .social-icons-wrapper {
        flex-wrap: nowrap;
        gap: 8px;
      }

      .profile-dropdown img {
        width: 28px;
        height: 28px;
        object-fit: cover;
      }
    }
  </style>
</head>

<body>
<header>
  <div class="top-bar">
    <div class="contact-info">
      <span><i class="fas fa-phone-alt"></i> (021) 552479</span>
      <span><i class="fas fa-envelope"></i> pd_pasar@yahoo.co.in</span>
    </div>
    <div class="social-icons-wrapper">
      <div class="social-icons">
         <a href="https://facebook.com/PerumdaKotaTangerang" target="_blank" rel="noopener noreferrer" class="hover:text-blue-500">
            <i class="fab fa-facebook"></i>
        </a>
        <a href="https://instagram.com/PerumdaKotaTangerang" target="_blank" rel="noopener noreferrer" class="hover:text-pink-400">
            <i class="fab fa-instagram"></i>
        </a>
        <a href="https://twitter.com/@PerumdaPasarTng" target="_blank" rel="noopener noreferrer" class="hover:text-white">
            <i class="fab fa-twitter"></i>
        </a>
      </div>

      @auth
      <div class="profile-dropdown">
        <img src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name) }}" onclick="toggleProfileDropdown()" alt="User">
        <ul class="profile-dropdown-menu" id="profile-dropdown">
          <li><a href="{{ route('public.alamat.index') }}">Alamat</a></li>
          <li><a href="{{ route('public.pengiriman.index') }}">Status Pengiriman</a></li>
          <li><a href="{{ route('public.transaksi.belum-bayar') }}">Belum Dibayar</a></li>
          <li><a href="{{ route('public.cart.index') }}">Keranjang Belanja</a></li>
          <li>
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Keluar</a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
          </li>
        </ul>
      </div>
      @endauth
    </div>
  </div>

  <div class="main-header">
    <div class="logo">
      <img src="{{ asset('uploads/images/logo.png') }}" alt="Logo">
    </div>
    <div class="menu-toggle" onclick="toggleMenu()"><span></span><span></span><span></span></div>
    <nav>
      <ul>
        <li><a href="{{ route('public.dashboard') }}">Beranda</a></li>
        <li class="dropdown">
          <div class="dropdown-toggle" onclick="toggleDropdown(this)">Tentang Kami</div>
          <ul class="dropdown-content">
            <li><a href="{{ route('public.selayang_pandang') }}">
    Selayang Pandang</a></li>
            <li><a href="{{ route('public.visi_misi') }}">Visi & Misi</a></li>
            <li><a href="{{ route('public.tupoksi') }}">Tupoksi</a></li>
            <li><a href="{{ route('public.peraturan.index') }}">Peraturan</a></li>
            <li><a href="{{ route('public.struktur.index') }}">Struktur Organisasi</a></li>
            <li><a href="{{ route('public.pimpinan') }}">Nama Pimpinan</a></li>
            <li><a href="{{ route('public.jabatan.index') }}">Nama Pejabat</a></li>
            <li><a href="{{ route('public.direksi') }}">Pesan Direksi</a></li>
          </ul>
        </li>

        <li class="dropdown">
          <div class="dropdown-toggle" onclick="toggleDropdown(this)">Info Lokasi</div>
          <ul class="dropdown-content">
            @if(isset($pasars) && $pasars->isNotEmpty())
              @foreach($pasars as $pasar)
                <li><a href="{{ route('public.pasar.show', $pasar->id) }}">{{ $pasar->nama_pasar }}</a></li>
              @endforeach
            @else
              <li><span>Data pasar tidak tersedia</span></li>
            @endif
          </ul>
        </li>

        <li><a href="{{ route('public.harga_akomodasi.index') }}">Info Pangan</a></li>
        <li><a href="{{ route('public.products.index') }}">Belanja</a></li>

        <li class="dropdown">
          <div class="dropdown-toggle" onclick="toggleDropdown(this)">Publikasi</div>
          <ul class="dropdown-content">
            <li><a href="{{ route('public.berita.index') }}">Berita</a></li>
            <li><a href="{{ url('public/kegiatan') }}">Kegiatan</a></li>
            <li><a href="{{ route('public.agenda.index') }}">Agenda</a></li>
            <li><a href="{{ route('public.galeri.index') }}">Galeri</a></li>
            <li><a href="{{ route('public.loker.index') }}">Lowongan Kerja</a></li>
          </ul>
        </li>

        <li><a href="{{ url('public/kontak') }}">Kontak Kami</a></li>
      </ul>
    </nav>
  </div>
</header>

<script>
  function toggleMenu() {
    document.querySelector('nav ul').classList.toggle('show');
  }

  function toggleDropdown(el) {
    el.parentElement.classList.toggle('active');
  }

  function toggleProfileDropdown() {
    const dropdown = document.getElementById('profile-dropdown');
    dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
  }

  document.addEventListener('click', function (e) {
    const dropdown = document.getElementById('profile-dropdown');
    const trigger = document.querySelector('.profile-dropdown img');
    if (dropdown && !dropdown.contains(e.target) && !trigger.contains(e.target)) {
      dropdown.style.display = 'none';
    }
  });
</script>
</body>
</html>
