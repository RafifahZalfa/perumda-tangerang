@extends('layouts.layout')

@section('title', 'Belanja Online Pasar Tangerang Rakyat')

@section('content')

@include('partials.accessibility')

<div class="container position-relative">

    <style>
        .cart-button:hover,
        .logout-button:hover {
            transform: scale(1.1);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
        }

        .logout-button:active {
            transform: scale(0.95);
            box-shadow: inset 2px 2px 4px rgba(0, 0, 0, 0.2),
                        inset -2px -2px 4px rgba(255, 255, 255, 0.5);
        }

        .beli-button:hover {
            transform: scale(1.05);
            background: linear-gradient(135deg, #218838, #1e7e34);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.25);
        }

        .banner-wrapper {
            width: 100%;
            overflow: hidden;
            border-radius: 20px;
            margin-bottom: 30px;
        }

        .banner-img {
            width: 100%;
            height: auto;
            display: block;
            border-radius: 20px;
        }

        @media (min-width: 768px) {
            .col-md-2-5 {
                flex: 0 0 auto;
                width: 20%;
            }
        }

        .card-img-top {
            height: 160px;
            object-fit: contain;
            background: #fff;
        }

        .card-body {
            padding: 0.5rem;
        }

        .card-title {
            font-size: 0.9rem;
        }

        .card-text {
            font-size: 0.85rem;
        }

        .card-footer {
            padding: 0.4rem;
        }

        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.85rem;
        }

        .badge-cart {
            font-size: 0.7rem;
            padding: 4px 6px;
        }

        @media (max-width: 576px) {
            h3.fw-bold {
                font-size: 1.2rem;
                text-align: center;
            }

            .form-select {
                max-width: 90%;
                margin: 0 auto;
            }

            .card {
                margin-left: auto;
                margin-right: auto;
            }
        }
    </style>

    {{-- Banner --}}
    <div class="banner-wrapper">
        <img src="{{ asset('images/bennerbelanja.png') }}" class="img-fluid banner-img" alt="Banner Belanja">
    </div>

    {{-- Header Atas --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center text-center gap-3 my-4">
        <h3 class="fw-bold mb-0 w-100">Produk Unggulan</h3>
        <div class="d-flex justify-content-center align-items-center gap-3">
            <div class="position-relative">
                <a href="{{ route('public.cart.index') }}" id="cart-icon"
                   class="rounded-circle border-0 shadow-lg cart-button d-flex align-items-center justify-content-center"
                   title="Lihat Keranjang"
                   style="background: linear-gradient(145deg, #ffffff, #e6e6e6); width: 50px; height: 50px;">
                    <i class="bi bi-cart3" style="font-size: 1.5rem; color: #333;"></i>
                </a>
                <span id="cart-count"
                      class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger badge-cart"
                      style="{{ ($cartCount ?? 0) == 0 ? 'display: none;' : '' }}">
                    {{ $cartCount ?? 0 }}
                </span>
            </div>

            {{-- TOMBOL LOGIN/LOGOUT --}}
            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="rounded-circle border-0 shadow-lg logout-button d-flex align-items-center justify-content-center"
                            title="Logout"
                            style="background: linear-gradient(145deg, #fff0f0, #f0e0e0); width: 50px; height: 50px;">
                        <i class="bi bi-box-arrow-right" style="font-size: 1.5rem; color: #b00020;"></i>
                    </button>
                </form>
            @endauth

            @guest
                <a href="{{ route('login') }}"
                   class="rounded-circle border-0 shadow-lg logout-button d-flex align-items-center justify-content-center"
                   title="Login"
                   style="background: linear-gradient(145deg, #e0f7ff, #d0efff); width: 50px; height: 50px;">
                    <i class="bi bi-box-arrow-in-right" style="font-size: 1.5rem; color: #007bff;"></i>
                </a>
            @endguest
        </div>
    </div>

    {{-- Filter Kategori --}}
    <form method="GET" action="{{ route('public.products.index') }}" class="text-center mb-4">
        <select name="category" onchange="this.form.submit()" class="form-select w-100 w-sm-auto mx-auto">
            <option value="">Semua</option>
            @foreach($kategoris as $kategori)
                <option value="{{ $kategori->id }}" {{ request('category') == $kategori->id ? 'selected' : '' }}>
                    {{ $kategori->nama_kategori }}
                </option>
            @endforeach
        </select>
    </form>

    {{-- Daftar Produk --}}
    <div class="row justify-content-center text-center">
        @foreach($products as $product)
            <div class="col-10 col-sm-6 col-md-4 col-lg-3 mb-4 d-flex justify-content-center">
                <div class="card shadow-sm rounded-4 h-100 w-100" style="max-width: 250px;">
                    <div style="height: 130px; background-color: #ffff;" class="d-flex align-items-center justify-content-center rounded-top-4">
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                             class="img-fluid" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                    </div>
                    <div class="card-body text-center py-2 px-2">
                        <h6 class="card-title fw-semibold small mb-1">{{ $product->name }}</h6>
                        <p class="card-text mb-1">Rp {{ number_format($product->price, 0, ',', '.') }}/kg</p>
                        <div class="small text-muted mb-1">Stok: {{ $product->stock ?? 0 }}</div>
                    </div>
                    <div class="card-footer bg-white text-center border-0 pb-3">
                        @auth
                            <div class="d-flex flex-column flex-sm-row justify-content-center align-items-center gap-2">
                                <form action="{{ route('public.cart.add', $product->id) }}" method="POST" class="add-to-cart-form m-0">
                                    @csrf
                                    <button type="submit"
                                            class="btn btn-outline-primary btn-sm rounded-2 px-2 py-1"
                                            data-stock="{{ $product->stock ?? 0 }}"
                                            data-image="{{ asset('storage/' . $product->image) }}"
                                            title="{{ ($product->stock ?? 0) <= 0 ? 'Stok habis' : 'Tambah ke keranjang' }}"
                                            {{ ($product->stock ?? 0) <= 0 ? 'disabled' : '' }}>
                                        <i class="bi bi-cart-plus"></i>
                                    </button>
                                </form>
                                <a href="{{ route('public.checkout.single', $product->id) }}"
                                   class="btn btn-success btn-sm rounded-2 px-2 py-1 beli-button {{ ($product->stock ?? 0) <= 0 ? 'disabled' : '' }}"
                                   title="{{ ($product->stock ?? 0) <= 0 ? 'Stok habis' : 'Langsung beli' }}">
                                    <i class="bi bi-bag-plus-fill me-1"></i> Beli
                                </a>
                            </div>
                        @else
                            <a href="{{ route('login') }}"
                               class="btn btn-outline-secondary btn-sm rounded-2 px-2 py-1"
                               title="Login dulu untuk tambah ke keranjang">
                                <i class="bi bi-cart-plus"></i>
                            </a>
                            <a href="{{ route('login') }}"
                               class="btn btn-secondary btn-sm rounded-2 px-2 py-1 ms-2"
                               title="Login dulu untuk beli produk">
                                <i class="bi bi-bag-plus-fill me-1"></i> Beli
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        @endforeach
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.add-to-cart-form').forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();

                const btn = form.querySelector('button[type="submit"]');
                const stock = parseInt(btn.dataset.stock);
                if (stock <= 0) {
                    alert('Maaf, stok produk ini sedang habis.');
                    return;
                }

                const imageSrc = btn.dataset.image;
                const cartIcon = document.getElementById('cart-icon');
                const btnRect = btn.getBoundingClientRect();
                const cartRect = cartIcon.getBoundingClientRect();

                const flyer = document.createElement('img');
                flyer.src = imageSrc;
                flyer.style.position = 'fixed';
                flyer.style.top = `${btnRect.top}px`;
                flyer.style.left = `${btnRect.left}px`;
                flyer.style.width = '60px';
                flyer.style.height = '60px';
                flyer.style.objectFit = 'cover';
                flyer.style.borderRadius = '10px';
                flyer.style.zIndex = 9999;
                flyer.style.transition = 'all 0.8s ease-in-out';
                document.body.appendChild(flyer);

                setTimeout(() => {
                    flyer.style.top = `${cartRect.top + cartRect.height / 2 - 20}px`;
                    flyer.style.left = `${cartRect.left + cartRect.width / 2 - 20}px`;
                    flyer.style.opacity = 0;
                    flyer.style.transform = 'scale(0.4)';
                }, 10);

                setTimeout(() => flyer.remove(), 1000);

                fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    const cartCountEl = document.getElementById('cart-count');
                    if (cartCountEl) {
                        cartCountEl.textContent = data.cartCount ?? 0;
                        if (data.cartCount > 0) {
                            cartCountEl.style.display = 'inline-block';
                        }
                    }
                });
            });
        });
    });
</script>

@endsection
