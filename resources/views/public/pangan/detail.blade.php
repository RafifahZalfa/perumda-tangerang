@extends('layouts.layout')

@section('title', 'Detail Info Pangan')

@include('partials.accessibility')

@section('content')
<section class="container mb-5">
    <!-- Judul Utama -->
    <h2 class="text-center mb-4 mt-5">{{ $kategori->nama_kategori }}</h2>

    <!-- Dropdown Filter -->
    <form action="{{ route('public.pangan.detail', ['slug' => $kategori->slug]) }}" method="GET" class="mb-3 text-center">
        <label for="pasar_id" class="form-label">Nama Pasar:</label>
        <select name="pasar_id" id="pasar_id" class="form-select w-auto d-inline-block" onchange="this.form.submit()">
            <option value="">Semua Pasar</option>
            @foreach ($pasars as $pasar)
                <option value="{{ $pasar->id }}" {{ (isset($pasarId) && $pasarId == $pasar->id) ? 'selected' : '' }}>
                    {{ $pasar->nama_pasar }}
                </option>
            @endforeach
        </select>
    </form>

    <!-- Teks kecil "Daftar Harga Harian" -->
    <p class="text-center text-secondary small mb-4">Daftar Harga Harian</p>

    @if($hargaHariIni->count() == 0)
        <p class="text-center">Tidak ada informasi komoditas untuk kategori ini.</p>
    @else
        <div class="row">
            @foreach ($hargaHariIni as $akomodasi)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-lg rounded-3 border-0">
                        <div class="card-body">
                            <h5 class="card-title text-truncate mb-3">{{ $akomodasi->nama_akomodasi }}</h5>
                            <p class="card-text text-muted mb-3" style="font-size: 0.9rem;">
                                {{ \Illuminate\Support\Str::limit($akomodasi->description ?? '', 100) }}
                            </p>

                            @if(!empty($akomodasi->harga))
                                <p class="card-text mb-2">
                                    <strong>Harga Hari Ini:</strong>
                                    <span class="text-primary" style="font-size: 1.1rem;">Rp
                                        {{ number_format($akomodasi->harga, 0, ',', '.') }}</span>
                                </p>
                            @endif

                            @if(isset($akomodasi->perubahan_harga))
                                <p class="card-text mb-0">
                                    <strong>Perubahan Harga:</strong>
                                    @if($akomodasi->perubahan_harga == 0)
                                        <span class="badge badge-secondary">Stabil</span>
                                    @elseif($akomodasi->perubahan_harga > 0)
                                        <span class="text-danger">
                                            Rp {{ number_format($akomodasi->perubahan_harga, 0, ',', '.') }}
                                            <span class="price-change up"><i class="fas fa-arrow-up"></i></span>
                                        </span>
                                    @else
                                        <span class="text-success">
                                            Rp {{ number_format(abs($akomodasi->perubahan_harga), 0, ',', '.') }}
                                            <span class="price-change down"><i class="fas fa-arrow-down"></i></span>
                                        </span>
                                    @endif
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>
@endsection

@section('styles')
<style>
    /* Judul utama */
    h2.text-center {
        margin-top: 80px;
        color: #000000;
        font-weight: 700;
        font-size: 2rem;
    }

    /* Teks kecil "Daftar Harga Harian" */
    p.text-secondary.small {
        font-size: 0.9rem;
        margin-top: -10px;
        color: #6c757d;
    }

    /* Kartu */
    .card {
        transition: transform 0.3s ease-in-out, box-shadow 0.3s ease;
        border-radius: 1rem;
        border: 1px solid #dee2e6;
        background: linear-gradient(to bottom right, #e6f0ff, #f8faff); /* biru sangat tipis */
    }

    .card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.1);
    }

    .card-title {
        font-size: 1.3rem;
        font-weight: 600;
        color: #000000;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    /* Optional icon before title, jika mau dipakai */
    .card-title::before {
        content: "\f805"; /* fa-carrot */
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        color: #ff7f50;
    }

    .card-text {
        font-size: 1rem;
        color: #343a40;
    }

    .badge-secondary {
        background-color: #adb5bd;
        color: #fff;
        font-size: 0.85rem;
        padding: 0.25rem 0.5rem;
        border-radius: 0.5rem;
    }

    .price-change {
        font-size: 1.4rem;
        font-weight: bold;
        display: inline-flex;
        align-items: center;
        margin-left: 6px;
        animation: bounceRotate 1.2s infinite ease-in-out;
    }

    .price-change.up i {
        color: #dc3545;
        transform: rotate(0deg);
    }

    .price-change.down i {
        color: #28a745;
        transform: rotate(180deg);
    }

    @keyframes bounceRotate {
        0%, 100% {
            transform: translateY(0) rotate(0deg);
        }
        25% {
            transform: translateY(-4px) rotate(-5deg);
        }
        50% {
            transform: translateY(0) rotate(0deg);
        }
        75% {
            transform: translateY(4px) rotate(5deg);
        }
    }

    @media (max-width: 768px) {
        .card-body {
            padding: 1rem;
        }

        .card-title {
            font-size: 1.15rem;
        }

        .price-change {
            font-size: 1.25rem;
        }
    }
</style>
@endsection
