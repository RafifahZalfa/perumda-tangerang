@extends('layouts.layout')

@section('title', 'Detail Pesanan')

@include('partials.accessibility')

@section('content')
@php
    $statuses = [
        'belum bayar' => 'Belum Bayar',
        'dikemas' => 'Dikemas',
        'dikirim' => 'Dikirim',
        'selesai' => 'Selesai',
    ];

    $statusSaatIni = $transaction->shipment->status ?? 'belum bayar';
@endphp

<div class="container">
    @if ($statusSaatIni === 'dibatalkan')
        <div class="status-cancelled">
            ❌ <strong>Pesanan ini telah DIBATALKAN</strong><br>
            <small>Alasan: {{ $transaction->shipment->cancel_reason ?? '-' }}</small>
        </div>
    @else
        @php $aktif = true; @endphp
        <div class="status-bar">
            @foreach ($statuses as $key => $label)
                <div class="status-item {{ $aktif ? 'active' : '' }}">
                    <span class="status-icon">{{ $aktif ? '🟢' : '⚪' }}</span>
                    {{ $label }}
                </div>
                @if ($key === $statusSaatIni)
                    @php $aktif = false; @endphp
                @endif
            @endforeach
        </div>
    @endif

    <div class="transaction-detail">
        <h3>Detail Pesanan {{ $transaction->transaction_code ?? 'PPT-' . str_pad($transaction->id, 5, '0', STR_PAD_LEFT) }}</h3>

        <div class="card-info"><strong>Nama Pembeli:</strong> {{ $transaction->name }}</div>
        <div class="card-info"><strong>Tanggal Transaksi:</strong> {{ $transaction->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</div>
        <div class="card-info"><strong>Alamat:</strong> {{ $transaction->address }}</div>
        <div class="card-info"><strong>Telepon:</strong> {{ $transaction->phone }}</div>
        <div class="card-info"><strong>Metode Pembayaran:</strong> {{ ucfirst($transaction->payment_method) }}</div>

        <h4>Daftar Produk</h4>
        @php $subtotal = 0; @endphp
        <ul>
            @foreach ($transaction->details as $detail)
                @php
                    $itemTotal = $detail->quantity * $detail->price;
                    $subtotal += $itemTotal;
                @endphp
                <li>
                    {{ $detail->product?->name ?? 'Produk tidak ditemukan' }} -
                    {{ $detail->quantity }}x Rp {{ number_format($detail->price, 0, ',', '.') }} =
                    <strong>Rp {{ number_format($itemTotal, 0, ',', '.') }}</strong>
                </li>
            @endforeach
        </ul>

        <ul class="list-total">
            <li><span>Subtotal</span><span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span></li>
            <li><span>Ongkir</span><span>Rp {{ number_format($transaction->ongkir ?? 0, 0, ',', '.') }}</span></li>
            <li class="total"><span>Total Bayar</span><span>Rp {{ number_format($subtotal + ($transaction->ongkir ?? 0), 0, ',', '.') }}</span></li>
        </ul>

        <div class="btn-wrapper">
            <a href="{{ route('public.pengiriman.index') }}" class="btn btn-secondary">Kembali ke Daftar Pesanan</a>
        </div>
    </div>
</div>
@endsection

<style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f5f7fa;
        color: #333;
    }

    .container {
        max-width: 700px;
        margin: 6rem auto 3rem;
        background: #fff;
        border-radius: 15px;
        padding: 2rem 3rem 4rem;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    .status-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        gap: 1rem;
    }

    .status-item {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        font-weight: 600;
        font-size: 1rem;
        color: #777;
        text-align: center;
        user-select: none;
    }

    .status-item.active {
        color: #198754;
    }

    .status-icon {
        font-size: 1.8rem;
        margin-bottom: 0.3rem;
        transition: color 0.3s ease;
    }

    .status-bar > .status-item:not(:last-child)::after {
        content: '';
        position: absolute;
        top: 22px;
        right: 0;
        width: 100%;
        height: 4px;
        background-color: #ccc;
        z-index: -1;
        margin-left: 10px;
        border-radius: 2px;
    }

    .status-bar > .status-item.active:not(:last-child)::after {
        background-color: #198754;
    }

    .status-item.active .status-icon {
        animation: pulseGreen 1.5s infinite;
    }

    @keyframes pulseGreen {
        0% { color: #198754; text-shadow: 0 0 5px #198754; }
        50% { color: #145c32; text-shadow: 0 0 15px #145c32; }
        100% { color: #198754; text-shadow: 0 0 5px #198754; }
    }

    .transaction-detail h3 {
        margin-bottom: 1.5rem;
        font-weight: 700;
        font-size: 1.5rem;
        color: #222;
        text-align: center;
    }

    .card-info {
        background-color: #f8f9fa;
        padding: 1rem;
        border-radius: 12px;
        margin-bottom: 1rem;
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.05);
    }

    .card-info strong {
        display: block;
        color: #198754;
        margin-bottom: 0.3rem;
    }

    .btn-wrapper {
        text-align: center;
        margin-top: 2rem;
    }

    .btn.btn-secondary {
        padding: 0.6rem 1.5rem;
        background-color: #6c757d;
        color: #fff;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: background-color 0.3s ease;
    }

    .btn.btn-secondary:hover {
        background-color: #565e64;
    }

    .status-cancelled {
        background-color: #f8d7da;
        color: #842029;
        padding: 1rem;
        border-radius: 10px;
        text-align: center;
        font-weight: bold;
        margin-bottom: 2rem;
        border: 1px solid #f5c2c7;
    }

    .list-total {
        list-style: none;
        padding: 0;
        margin-top: 1.5rem;
        border-top: 1px solid #dee2e6;
        padding-top: 1rem;
    }

    .list-total li {
        display: flex;
        justify-content: space-between;
        padding: 0.3rem 0;
        font-weight: 500;
        font-size: 1rem;
    }

    .list-total li.total {
        font-weight: 700;
        font-size: 1.1rem;
        border-top: 2px solid #ccc;
        padding-top: 0.7rem;
        margin-top: 0.7rem;
    }
@media (max-width: 600px) {
    .container {
        padding: 1.2rem 0.7rem;
        margin: 4rem 0.2rem 2rem;
    }

    .transaction-detail h3 {
        font-size: 1.5rem;
        text-align: center;
    }

    .card-info {
        padding: 1.1rem;
        font-size: 1.05rem;
        border-radius: 14px;
        margin-bottom: 1rem;
    }

    .card-info strong {
        font-size: 1.1rem;
        margin-bottom: 0.4rem;
    }

    .status-bar {
        flex-wrap: nowrap;
        flex-direction: row;
        overflow-x: auto;
        justify-content: flex-start;
        align-items: flex-start;
        gap: 1rem;
        padding-bottom: 1rem;
        scroll-snap-type: x mandatory;
    }

    .status-item {
        min-width: 100px;
        scroll-snap-align: start;
        font-size: 0.95rem;
    }

    .status-icon {
        font-size: 1.6rem;
    }

    .list-total li {
        font-size: 1rem;
    }

    .list-total li.total {
        font-size: 1.1rem;
    }

    .btn.btn-secondary {
        font-size: 1rem;
        padding: 0.7rem 1.2rem;
    }

    .status-bar > .status-item:not(:last-child)::after {
        display: none;
    }
}
</style>
