@extends('layouts.layout')

@section('title', 'Konfirmasi Pembayaran')

@include('partials.accessibility')

@section('content')

<style>
    .qris-img {
        max-width: 100%;
        width: 250px;
        height: auto;
        margin: 0 auto;
        display: block;
    }

   @media (max-width: 576px) {
    .card {
        margin: 0 1rem;
        padding: 0.5rem;
    }

    .card-body > *:not(:last-child) {
        margin-bottom: 0.75rem;
    }

    h4, h5 {
        font-size: 1.1rem;
    }

    table td, table th {
        font-size: 0.85rem;
        padding: 0.25rem;
    }

    .alert-info span {
        font-size: 1.2rem;
    }

    .btn {
        font-size: 0.9rem;
        padding: 0.4rem 0.75rem;
    }

    .table-responsive {
        max-height: 300px;
        overflow-y: auto;
    }
}
</style>


<div class="container my-3 px-3 px-md-0">
    <div class="card shadow mx-auto" style="max-width: 600px;" id="strukArea">
        <div class="card-header text-center text-white" style="background-color: #2e5a87;">
            <h4 class="mb-0">Konfirmasi Pembayaran</h4>
        </div>
        <div class="card-body">

            {{-- Informasi Pelanggan --}}
            <div class="mb-3">
                <p><strong>Nama:</strong> {{ $transaction->name }}</p>
                <p><strong>Alamat:</strong> {{ $transaction->address }}</p>
                <p><strong>No. Telepon:</strong> {{ $transaction->phone }}</p>
                <p><strong>Metode Pembayaran:</strong>
                    @if($transaction->payment_method === 'qris')
                        QRIS
                    @elseif($transaction->payment_method === 'cod')
                        Cash On Delivery (COD)
                    @elseif($transaction->payment_method === 'transfer')
                        Transfer Bank
                    @else
                        {{ ucfirst($transaction->payment_method) }}
                    @endif
                </p>

                @if($transaction->payment_method === 'qris')
                    <div class="text-center">
                        <p><strong>Silakan scan QRIS berikut:</strong></p>
                        <div class="d-flex justify-content-center">
                            <img src="{{ asset('images/qris.png') }}" alt="QRIS" class="img-fluid rounded qris-img">
                        </div>
                    </div>
                @endif

                @if($transaction->payment_method === 'transfer')
                    <div class="alert alert-warning mt-2">
                        Silakan transfer ke rekening berikut:<br>
                        <strong>Bank BRI</strong><br>
                        No. Rekening:
                        <span class="d-inline-flex align-items-center">
                            <strong id="rekening-text" class="me-2">1234-5678-9012-3456</strong>
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="copyRekening()">
                                <i class="bi bi-clipboard"></i> Salin
                            </button>
                        </span><br>
                        a.n. <strong>PERUMDA Pasar Kota Tangerang</strong>
                    </div>
                @endif
            </div>

            {{-- Detail Produk --}}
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
                            @php $total_bayar = $total + ($transaction->ongkir ?? 0); @endphp
                            <th>Rp{{ number_format($total_bayar, 0, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            {{-- Total yang Harus Dibayar --}}
            <div class="alert alert-info text-center">
                <strong>Total yang harus dibayar:</strong><br>
                <span class="fs-4 fw-bold">Rp{{ number_format($total_bayar, 0, ',', '.') }}</span>
            </div>

            {{-- Countdown expired --}}
            @if ($transaction->status_pembayaran === 'pending' && $transaction->expires_at && $transaction->payment_method !== 'cod')
                <div class="alert alert-danger text-center fw-bold" id="countdown">
                    Pembayaran harus dilakukan dalam 6 jam.
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        let expiresAt = new Date("{{ \Carbon\Carbon::parse($transaction->expires_at)->format('Y-m-d\TH:i:sP') }}").getTime();
                        let countdownEl = document.getElementById("countdown");

                        let x = setInterval(function () {
                            let now = new Date().getTime();
                            let distance = expiresAt - now;

                            if (distance < 0) {
                                clearInterval(x);
                                countdownEl.innerHTML = "<strong class='text-danger'>Transaksi kedaluwarsa.</strong>";
                            } else {
                                let hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                                let minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                                let seconds = Math.floor((distance % (1000 * 60)) / 1000);
                                countdownEl.innerHTML =
                                    "Sisa waktu pembayaran: <strong>" + hours + "j " + minutes + "m " + seconds + "d</strong>";
                            }
                        }, 1000);
                    });
                </script>
            @endif

            {{-- Form Upload Bukti Pembayaran --}}
            @if(in_array($transaction->payment_method, ['qris', 'transfer']) && !$transaction->payment_proof)
            <form action="{{ route('public.checkout.upload_bukti', $transaction->id) }}" method="POST" enctype="multipart/form-data" class="mt-4">
                @csrf
                <div class="mb-3">
                    <label for="payment_proof" class="form-label">Upload Bukti Pembayaran:</label>
                    <input type="file" name="payment_proof" id="payment_proof" class="form-control" required>
                </div>
                <div class="text-center">
                    <button type="submit" class="btn btn-success" id="submitBtn" disabled>Kirim & Lanjut ke Struk</button>
                </div>
            </form>

            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const fileInput = document.getElementById('payment_proof');
                    const submitBtn = document.getElementById('submitBtn');

                    fileInput.addEventListener('change', function () {
                        submitBtn.disabled = !fileInput.files.length;
                    });
                });
            </script>
            @endif

            {{-- Tombol Lanjut ke Struk --}}
            @if(($transaction->payment_method === 'cod') || $transaction->payment_proof)
                <div class="text-center mt-4">
                    <a href="{{ route('public.checkout.struk', $transaction->id) }}" class="btn btn-primary">
                        Lanjut ke Struk
                    </a>
                </div>
            @endif

            {{-- Tombol ke Halaman Belum Bayar --}}
            @if(in_array($transaction->payment_method, ['qris', 'transfer']) && !$transaction->payment_proof)
                <div class="text-center mt-3">
                    <a href="{{ route('public.transaksi.belum-bayar') }}" class="btn btn-outline-secondary">
                        Lihat Status Pembayaran
                    </a>
                </div>
            @endif

        </div>
    </div>
</div>

{{-- Script salin rekening --}}
<script>
    function copyRekening() {
        const rekeningText = document.getElementById('rekening-text').innerText;
        navigator.clipboard.writeText(rekeningText).then(function () {
            alert('Nomor rekening berhasil disalin!');
        }, function (err) {
            alert('Gagal menyalin nomor rekening.');
        });
    }
</script>
@endsection
