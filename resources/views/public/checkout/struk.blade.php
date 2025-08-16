@extends('layouts.layout')

@section('title', 'Struk Belanja')

@include('partials.accessibility')

@section('content')

{{-- Loading Animation --}}
@if($show_loading ?? false)
    <div id="loading-overlay">
        <div id="spinner-box" class="text-center text-white">
            <div class="spinner-border text-light" style="width: 3rem; height: 3rem;"></div>
            <p class="mt-3">Memproses pembayaran...</p>
        </div>
        <div id="success-animation" class="d-none text-center text-white">
            <div class="checkmark-circle">
                <div class="checkmark"></div>
            </div>
            <h4 class="mt-3">Checkout Berhasil</h4>
        </div>
    </div>

    <style>
        #loading-overlay {
            position: fixed;
            display: none;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background-color: rgba(0, 0, 0, 0.85);
            z-index: 9999;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .checkmark-circle {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background-color: #4caf50;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: auto;
        }
        .checkmark {
            width: 25px;
            height: 50px;
            border: solid #fff;
            border-width: 0 5px 5px 0;
            transform: rotate(45deg);
            animation: drawCheck 0.6s ease-out forwards;
        }
        @keyframes drawCheck {
            0% { width: 0; height: 0; }
            100% { width: 25px; height: 50px; }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const overlay = document.getElementById('loading-overlay');
            const spinnerBox = document.getElementById('spinner-box');
            const successAnimation = document.getElementById('success-animation');

            overlay.style.display = 'flex';
            spinnerBox.style.display = 'block';
            successAnimation.classList.add('d-none');

            setTimeout(() => {
                spinnerBox.style.display = 'none';
                successAnimation.classList.remove('d-none');
            }, 2500);

            setTimeout(() => {
                overlay.style.display = 'none';
            }, 4000);
        });
    </script>
@endif

{{-- STRUK --}}
<div class="container my-5">
    <div class="card shadow mx-auto" style="max-width: 600px;">
        <div class="card-header text-center text-white" style="background-color: #2e5a87;">
            <h4 class="mb-0">Struk Belanja</h4>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <p><strong>Nama:</strong> {{ $transaction->name }}</p>
                <p><strong>Alamat:</strong> {{ $transaction->address }}</p>
                <p><strong>No. Telepon:</strong> {{ $transaction->phone }}</p>
                <p><strong>Metode Pembayaran:</strong>
                    @if($transaction->payment_method == 'qris')
                        QRIS
                    @elseif($transaction->payment_method == 'cod')
                        Cash On Delivery (COD)
                    @else
                        {{ ucfirst($transaction->payment_method) }}
                    @endif
                </p>
            </div>

            <h5 class="border-bottom pb-2 mb-3">Detail Produk</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-sm">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th>Jumlah</th>
                            <th>Harga</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $total = 0; @endphp
                        @foreach ($transaction->details as $detail)
                            @php
                                $name = $detail->product->name ?? 'Nama tidak ditemukan';
                                $price = $detail->price;
                                $quantity = $detail->quantity;
                                $subtotal = $price * $quantity;
                                $total += $subtotal;
                            @endphp
                            <tr>
                                <td>{{ $name }}</td>
                                <td>x{{ $quantity }}</td>
                                <td>Rp{{ number_format($price, 0, ',', '.') }}</td>
                                <td>Rp{{ number_format($subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">Subtotal</th>
                            <th>Rp{{ number_format($total, 0, ',', '.') }}</th>
                        </tr>
                        <tr>
                            <th colspan="3" class="text-end">Ongkir</th>
                            <th>Rp{{ number_format($transaction->ongkir ?? 0, 0, ',', '.') }}</th>
                        </tr>
                        <tr>
                            <th colspan="3" class="text-end">Total Bayar</th>
                            <th>Rp{{ number_format($total + ($transaction->ongkir ?? 0), 0, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="text-center mt-3">
        <a href="{{ route('public.pengiriman.show', $transaction->id) }}" class="btn btn-outline-success">
            Lihat Status Pengiriman
        </a>
    </div>

    <div class="text-center mt-4">
        <a href="{{ route('public.products.index') }}" class="btn text-white" style="background-color: #2e5a87;">
            Kembali ke Belanja
        </a>
    </div>
</div>

