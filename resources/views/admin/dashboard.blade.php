@extends('layouts.app')

@section('title', 'Beranda Admin')

@section('content')
<style>
  .card-link {
    text-decoration: none !important;
  }
</style>


<div class="container py-5">
    <h2 class="text-center mb-4" style="font-size: 2rem; font-weight: 700;">
         Selamat Datang, Admin! 
    </h2>

    <p class="text-center text-muted mb-5">
        Semangat mengelola data pasar dengan efisien dan akurat 🚀
    </p>

    <div class="row g-4">
        <!-- Widget Pesan Baru -->
        <div class="col-md-4">
            <a href="{{ route('admin.pesan.index') }}" class="card-link">
                <div class="card text-white bg-pink shadow-lg hover-effect" style="background-color: #ff6b81;">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <i class="fas fa-envelope fa-4x"></i>
                            <h5 class="card-title mt-3">📩 Pesan Baru</h5>
                        </div>
                        <div class="mt-auto">
                            <h2>{{ $unreadMessagesCount ?? 0 }}</h2>
                            <p class="mb-0">Pesan belum dibaca</p>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Widget Total Pasar -->
        <div class="col-md-4">
            <a href="{{ route('admin.pasar.index') }}" class="card-link">
                <div class="card text-white shadow-lg hover-effect" style="background-color: #70c1b3;">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <i class="fas fa-store fa-4x"></i>
                            <h5 class="card-title mt-3">🏪 Total Pasar</h5>
                        </div>
                        <div class="mt-auto">
                            <h2>{{ $totalPasar ?? 0 }}</h2>
                            <p class="mb-0">Pasar terdaftar</p>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Widget Total Kategori -->
        <div class="col-md-4">
            <a href="{{ route('admin.kategori.index') }}" class="card-link">
                <div class="card text-white shadow-lg hover-effect" style="background-color: #feca57;">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <i class="fas fa-list fa-4x"></i>
                            <h5 class="card-title mt-3">📚 Total Kategori</h5>
                        </div>
                        <div class="mt-auto">
                            <h2>{{ $totalKategori ?? 0 }}</h2>
                            <p class="mb-0">Kategori tersedia</p>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Widget Total Satuan -->
        <div class="col-md-4">
            <a href="{{ route('admin.satuan.index') }}" class="card-link">
                <div class="card text-white shadow-lg hover-effect" style="background-color: #48dbfb;">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <i class="fas fa-boxes fa-4x"></i>
                            <h5 class="card-title mt-3">📦 Total Satuan</h5>
                        </div>
                        <div class="mt-auto">
                            <h2>{{ $totalSatuan ?? 0 }}</h2>
                            <p class="mb-0">Satuan produk</p>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Widget Total Produk -->
        <div class="col-md-4">
            <a href="{{ route('admin.products.index') }}" class="card-link">
                <div class="card text-white shadow-lg hover-effect" style="background-color: #9b59b6;">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <i class="fas fa-box fa-4x"></i>
                            <h5 class="card-title mt-3">🛍 Total Produk</h5>
                        </div>
                        <div class="mt-auto">
                            <h2>{{ $totalProduk ?? 0 }}</h2>
                            <p class="mb-0">Produk tersedia</p>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Widget Total Transaksi -->
        <div class="col-md-4">
            <a href="{{ route('admin.transaction.index') }}" class="card-link">
                <div class="card text-white shadow-lg hover-effect" style="background-color: #576574;">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <i class="fas fa-receipt fa-4x"></i>
                            <h5 class="card-title mt-3">🧾 Total Transaksi</h5>
                        </div>
                        <div class="mt-auto">
                            <h2>{{ $totalTransaksi ?? 0 }}</h2>
                            <p class="mb-0">Transaksi tercatat</p>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Chart Doughnut -->
    <div style="max-width: 350px; margin: 40px auto 60px;">
        <canvas id="dashboardChart"></canvas>
    </div>

    {{-- Bukti Pembayaran --}}
    @if(isset($transaction) && $transaction->payment_proof)
        <div class="text-center mt-5">
            <h5>🧾 Bukti Pembayaran</h5>
            <img src="{{ asset('storage/bukti/' . $transaction->payment_proof) }}" alt="Bukti Pembayaran" class="img-fluid rounded shadow" style="max-width: 300px;">
        </div>
    @endif

</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('dashboardChart').getContext('2d');
    const chart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Pesan', 'Pasar', 'Kategori', 'Satuan', 'Produk', 'Transaksi'],
            datasets: [{
                label: 'Ringkasan Data',
                data: [
                    {{ $unreadMessagesCount ?? 0 }},
                    {{ $totalPasar ?? 0 }},
                    {{ $totalKategori ?? 0 }},
                    {{ $totalSatuan ?? 0 }},
                    {{ $totalProduk ?? 0 }},
                    {{ $totalTransaksi ?? 0 }}
                ],
                backgroundColor: [
                    '#ff6b81',  // Pesan Baru
                    '#70c1b3',  // Pasar
                    '#feca57',  // Kategori
                    '#48dbfb',  // Satuan
                    '#9b59b6',  // Produk
                    '#576574'   // Transaksi
                ],
                borderRadius: 10,
                borderWidth: 2,
                borderColor: '#fff',
                hoverOffset: 30
            }]
        },
        options: {
            responsive: true,
            aspectRatio: 1,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        font: {
                            family: 'Poppins',
                            size: 14,
                            weight: '600'
                        },
                        padding: 20
                    }
                },
                tooltip: {
                    enabled: true,
                    backgroundColor: 'rgba(0,0,0,0.8)',
                    titleFont: {
                        family: 'Poppins',
                        size: 16,
                        weight: '700'
                    },
                    bodyFont: {
                        family: 'Poppins',
                        size: 14
                    },
                    cornerRadius: 6,
                    padding: 10
                }
            },
            animation: {
                animateRotate: true,
                animateScale: true
            }
        }
    });
</script>
@endsection