<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', 'Admin Dashboard')</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet" />
  
  <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

<style>
body {
  margin: 0;
  font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
  background-color: #F0F8FF;
}

.sidebar {
  width: 250px;
  background-color: #FFF;
  position: fixed;
  top: 0;
  bottom: 0;
  left: 0;
  padding: 1rem 0;
  overflow-y: auto;
  transition: all 0.3s ease;
  z-index: 1040;
  box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
}

.sidebar.collapsed {
  width: 70px;
}

.sidebar .brand {
  text-align: center;
  font-weight: bold;
  font-size: 1.6rem;
  margin-bottom: 1.5rem;
  transition: all 0.3s ease;
  white-space: nowrap;
  color: #ffcc00;
  padding: 10px 0;
}

.sidebar .brand-text {
  color: #001f3f;
  font-size: 1.2rem;
  transition: all 0.3s ease;
}

.sidebar .logo-perumda {
  width: 170px;
  height: auto;
  margin-bottom: 10px;
  filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.5));
  transition: all 0.3s ease;
}

.sidebar.collapsed .logo-perumda {
  width: 40px;
  margin-bottom: 0;
}

.sidebar.collapsed .brand-text {
  display: none;
}

.sidebar .nav-link {
  color: #001f3f;
  padding: 0.75rem 1.25rem;
  display: flex;
  align-items: center;
  position: relative;
  transition: background 0.3s ease, padding 0.3s ease;
}

.sidebar .nav-link i {
  margin-right: 10px;
  transition: all 0.3s ease;
  min-width: 20px;
  text-align: center;
}

.sidebar.collapsed .nav-link {
  justify-content: center;
  padding-left: 0.5rem;
  padding-right: 0.5rem;
}

.sidebar.collapsed .nav-link span {
  display: none !important;
}

.sidebar.collapsed .nav-link i {
  margin-right: 0;
}

.sidebar.collapsed .collapse {
  display: none !important;
}

.sidebar .nav-link.active {
  background: #ffcc00;
  color: #4c7bb9;
  font-weight: bold;
}

.sidebar .nav-link:hover {
  background: #6ea9e6;
  text-decoration: none;
}

/* === Ikon Pesan (fa-envelope) jadi ungu === */
.sidebar .nav-link .fa-envelope,
.sidebar .nav-link:hover .fa-envelope,
.sidebar .nav-link.active .fa-envelope {
  color: purple !important;
}

/* === Ikon Beranda (fa-home) jadi pink === */
.sidebar .nav-link .fa-home,
.sidebar .nav-link:hover .fa-home,
.sidebar .nav-link.active .fa-home {
  color: hotpink !important;
}

/* === Teks "Beranda" tetap hitam meskipun hover/active === */
.sidebar .nav-link .fa-home + span {
  color: #000 !important;
}

.sidebar .nav-link:hover .fa-home + span,
.sidebar .nav-link.active .fa-home + span {
  color: #000 !important;
}

/* --- Badge Notifikasi Pesan --- */
.sidebar .nav-link .badge {
  position: absolute;
  top: 8px;
  right: 12px;
  min-width: 20px;
  height: 20px;
  line-height: 20px;
  font-size: 0.7rem;
  text-align: center;
  padding: 0;
  border-radius: 50%;
  background-color: #dc3545;
  color: white;
  z-index: 1;
}

.sidebar.collapsed .nav-link .badge {
  top: 6px;
  right: 10px;
  min-width: 18px;
  height: 18px;
  line-height: 18px;
  font-size: 0.65rem;
  transform: scale(0.9);
}

.content {
  margin-left: 250px;
  padding: 2rem;
  transition: margin-left 0.3s ease;
  min-height: 100vh;
  background: #F0FAFF;
}

.content.collapsed {
  margin-left: 70px;
}

.toggle-btn {
  position: fixed;
  top: 15px;
  left: 260px;
  background: #87bff3;
  border: none;
  color: white;
  padding: 8px 12px;
  border-radius: 4px;
  cursor: pointer;
  z-index: 1051;
  transition: left 0.3s ease;
}

.sidebar.collapsed ~ .toggle-btn {
  left: 80px;
}

/* --- MOBILE --- */
@media (max-width: 768px) {
  .sidebar {
    left: -250px;
  }

  .sidebar.show {
    left: 0;
  }

  .content {
    margin-left: 0 !important;
  }

  .toggle-btn {
    left: 10px !important;
  }

  .sidebar .nav-link .badge {
    top: 6px;
    right: 10px;
  }
}
</style>

</head>
<body>
<div class="sidebar" id="sidebar">
  <div class="brand d-flex flex-column align-items-center justify-content-center text-center">
    <img src="{{ asset('uploads/images/logo.png') }}" alt="Logo Perumda" class="logo-perumda">
    <span class="brand-text">Welcome Admin</span>
  </div>

  <ul class="nav flex-column">
    <li class="nav-item">
      <a class="nav-link @if(Request::is('admin')) active @endif" href="{{ route('admin.dashboard') }}">
        <i class="fas fa-home"></i><span> Beranda</span>
      </a>
    </li>
    
<a href="{{ route('admin.pesan.index') }}" class="nav-link position-relative d-flex align-items-center">
  <i class="fas fa-envelope pesan-icon me-2"></i>
  <span class="pesan-text">Pesan Masuk</span>

  @if($unreadMessagesCount > 0)
    <span class="badge bg-danger text-white rounded-circle pesan-badge">
      {{ $unreadMessagesCount }}
    </span>
  @endif
</a>
    </li>

      <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.pasar.index') }}">
          <i class="fas fa-store text-success"></i><span> Data Pasar</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.kategori.index') }}">
          <i class="fas fa-list text-warning"></i><span> Data Kategori</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.satuan.index') }}">
          <i class="fas fa-balance-scale text-secondary"></i><span> Data Satuan</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.harga_akomodasi.index') }}">
          <i class="fas fa-tags text-info"></i><span> Data Harga Komoditas</span>
        </a>
      </li>

      <!-- Tentang Kami Dropdown -->
      <li class="nav-item">
        <a
          class="nav-link"
          data-bs-toggle="collapse"
          href="#tentangKamiCollapse"
          role="button"
          aria-expanded="false"
          aria-controls="tentangKamiCollapse"
        >
          <i class="fas fa-info-circle"></i><span> Tentang Kami</span>
        </a>
        <div class="collapse" id="tentangKamiCollapse">
          <ul class="nav flex-column ms-3">
            <li class="nav-item">
              <a class="nav-link" href="{{ route('admin.selayang_pandang.index') }}"><span>Selayang Pandang</span></a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('admin.visi_misi.index') }}"><span>Visi Misi</span></a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('admin.tupoksi.index') }}"><span>Tupoksi</span></a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('admin.peraturan.index') }}"><span>Peraturan</span></a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('admin.struktur.index') }}"><span>Struktur Organisasi</span></a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('admin.pimpinan.index') }}"><span>Nama Pimpinan</span></a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('admin.jabatan.index') }}"><span>Nama Jabatan</span></a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('admin.pesan_direksi.index') }}"><span>Pesan Direksi</span></a>
            </li>
          </ul>
        </div>
      </li>

      <!-- Publikasi Dropdown -->
      <li class="nav-item">
        <a
          class="nav-link"
          data-bs-toggle="collapse"
          href="#publikasiCollapse"
          role="button"
          aria-expanded="false"
          aria-controls="publikasiCollapse"
        >
          <i class="fas fa-bullhorn"></i><span> Publikasi</span>
        </a>
        <div class="collapse" id="publikasiCollapse">
          <ul class="nav flex-column ms-3">
            <li class="nav-item">
              <a class="nav-link" href="{{ route('admin.berita.index') }}"><span>Berita</span></a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('admin.event.index') }}"><span>Kegiatan</span></a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('admin.agenda.index') }}"><span>Agenda</span></a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('admin.galeri.index') }}"><span>Galeri</span></a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('admin.loker.index') }}"><span>Info Loker</span></a>
            </li>
          </ul>
        </div>
      </li>

      <!-- Belanja Dropdown -->
      <li class="nav-item">
        <a
          class="nav-link"
          data-bs-toggle="collapse"
          href="#belanjaCollapse"
          role="button"
          aria-expanded="false"
          aria-controls="belanjaCollapse"
        >
          <i class="fas fa-shopping-cart"></i><span> Belanja</span>
        </a>
        <div class="collapse" id="belanjaCollapse">
          <ul class="nav flex-column ms-3">
            <li class="nav-item">
              <a class="nav-link" href="{{ route('admin.products.index') }}"><span>Data Produk</span></a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('admin.transaction.index') }}"><span>Data Transaksi</span></a>
            </li>
             <li><a class="nav-link" href="{{ route('admin.shipments.index') }}">
            Status Pengiriman
            @if($jumlahPengirimanBaru > 0)
              <span class="badge bg-danger ms-2">{{ $jumlahPengirimanBaru }}</span>
            @endif
          </a></li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('admin.ongkir.index') }}"><span>Harga Pengiriman</span></a>
            </li>
          </ul>
        </div>
      </li>

      <li class="nav-item">
        <a class="nav-link text-danger" href="{{ route('admin.logout') }}">
          <i class="fas fa-sign-out-alt"></i><span> Logout</span>
        </a>
      </li>
    </ul>
  </div>

  <!-- Tombol toggle -->
  <button class="toggle-btn" id="toggle-btn" aria-label="Toggle Sidebar">
    <i class="fas fa-angle-double-left"></i>
  </button>

  <!-- Overlay khusus HP -->
  <div class="overlay" id="overlay"></div>

  <!-- Main Content -->
  <div class="content" id="main-content">
    <main class="container my-4 p-4 bg-white rounded shadow">
      @yield('content')
    </main>
  </div>
  
  <!-- Audio Notif -->
<audio id="notifSound" src="{{ asset('notif.mp3') }}"></audio>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<script>
  const sidebar = document.getElementById('sidebar');
  const toggleBtn = document.getElementById('toggle-btn');
  const content = document.getElementById('main-content');
  const overlay = document.getElementById('overlay');

  function isMobile() {
    return window.innerWidth <= 768;
  }

  toggleBtn.addEventListener('click', () => {
    if (isMobile()) {
      sidebar.classList.toggle('show');
      overlay.classList.toggle('active');
    } else {
      sidebar.classList.toggle('collapsed');
      content.classList.toggle('collapsed');

      // Ganti ikon panah
      const icon = toggleBtn.querySelector('i');
      if (sidebar.classList.contains('collapsed')) {
        icon.classList.remove('fa-angle-double-left');
        icon.classList.add('fa-angle-double-right');
      } else {
        icon.classList.remove('fa-angle-double-right');
        icon.classList.add('fa-angle-double-left');
      }
    }
  });

  overlay.addEventListener('click', () => {
    sidebar.classList.remove('show');
    overlay.classList.remove('active');
  });

  window.addEventListener('resize', () => {
    if (!isMobile()) {
      sidebar.classList.remove('show');
      overlay.classList.remove('active');
      sidebar.classList.remove('collapsed');
      content.classList.remove('collapsed');
    }
  });

  if (isMobile()) {
    sidebar.classList.remove('collapsed');
    content.classList.remove('collapsed');
  }

  // === POLLING PESAN MASUK GLOBAL ===
  let lastCheck = Date.now();
  const notifSound = new Audio('{{ asset('notif.mp3') }}');
  const pesanBadge = document.getElementById('pesan-badge');

  function notifyBrowser(title, message) {
    if (Notification.permission === 'granted') {
      new Notification(title, { body: message, icon: '{{ asset("uploads/images/logo.png") }}' });
    }
  }

  if (Notification.permission !== 'granted') {
    Notification.requestPermission();
  }

  setInterval(() => {
    fetch("{{ route('admin.pesan.checkNew') }}?since=" + lastCheck)
      .then(res => res.json())
      .then(data => {
        if (data.newMessages && data.newMessages.length > 0) {
          notifSound.currentTime = 0;
          notifSound.play().catch(e => console.log("Gagal play:", e));
          notifyBrowser("Pesan Baru Masuk", "Ada " + data.newMessages.length + " pesan baru.");

          // Update badge angka
          pesanBadge.style.display = 'inline-block';
          const current = parseInt(pesanBadge.textContent) || 0;
          pesanBadge.textContent = current + data.newMessages.length;
        }
        lastCheck = Date.now();
      })
      .catch(err => console.error('Polling error:', err));
  }, 7000);
</script>
</body>
</html>
