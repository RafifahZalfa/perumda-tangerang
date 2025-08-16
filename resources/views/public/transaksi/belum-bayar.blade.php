@extends('layouts.layout')

@section('title', 'Transaksi Belum Dibayar')

@include('partials.accessibility')

@section('content')
<div class="container py-5">
    <h2 class="mb-4 text-center">🕒 Transaksi Belum Dibayar</h2>

    @if($transactions->isEmpty())
        <div class="alert alert-info text-center">Tidak ada transaksi yang belum dibayar.</div>
    @else
        <div class="table-responsive shadow-sm rounded">
            <table class="table table-striped text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>No. HP</th>
                        <th>Metode</th>
                        <th>Total</th>
                        <th>Sisa Waktu</th>
                        <th>Produk</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
@foreach($transactions as $trx)
    @php
        $expiresTimestamp = \Carbon\Carbon::parse($trx->expires_at)->timestamp;
        $isBatal = $trx->status_transaksi === 'batal';
    @endphp
    <tr class="{{ $isBatal ? 'table-danger fw-semibold' : '' }}">
        <td>{{ $trx->transaction_code ?? 'PPT-' . str_pad($trx->id, 5, '0', STR_PAD_LEFT) }}</td>
        <td>{{ $trx->name }}</td>
        <td class="text-start" style="max-width: 180px; white-space: normal;">{{ $trx->address }}</td>
        <td>{{ $trx->phone }}</td>
        <td>
            @if($trx->payment_method === 'qris')
                <span class="badge bg-info text-dark">QRIS</span>
            @elseif($trx->payment_method === 'cod')
                <span class="badge bg-secondary">COD</span>
            @elseif($trx->payment_method === 'transfer')
                <span class="badge bg-dark">Transfer</span>
            @else
                <span class="text-muted">-</span>
            @endif
        </td>
        <td>Rp{{ number_format($trx->total_price + $trx->ongkir, 0, ',', '.') }}</td>
        <td>
            @if ($isBatal)
                <span class="badge bg-danger">Dibatalkan</span>
            @else
                <span class="badge bg-danger" id="countdown-{{ $trx->id }}" data-expire="{{ $expiresTimestamp }}">
                    Menghitung...
                </span>
            @endif
        </td>
        <td class="text-start">
            <ul class="ps-3 mb-0 small">
                @foreach ($trx->details as $detail)
                    <li>{{ $detail->product->name ?? '-' }} ({{ $detail->quantity }}x)</li>
                @endforeach
            </ul>
        </td>
        <td>
            @if ($isBatal)
                <span class="badge bg-danger">Pesanan Dibatalkan</span>
            @elseif ($trx->payment_status === 'waiting_verification')
                <span class="badge bg-info text-dark">Menunggu Verifikasi</span>
            @elseif (\Carbon\Carbon::now()->gt($trx->expires_at))
                <button class="btn btn-sm btn-outline-secondary" disabled>Waktu Habis</button>
            @else
                <a href="{{ route('public.checkout.success', $trx->id) }}" class="btn btn-sm btn-outline-primary">Bayar Sekarang</a>
            @endif
        </td>
    </tr>
@endforeach
</tbody>
            </table>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    function startCountdown() {
        const elements = document.querySelectorAll('[id^="countdown-"]');

        elements.forEach(el => {
            const expireTimestamp = parseInt(el.getAttribute('data-expire')) * 1000;

            function update() {
                const now = Date.now();
                const diff = expireTimestamp - now;

                if (diff <= 0) {
                    el.textContent = "Expired";
                    el.classList.remove('bg-danger');
                    el.classList.add('bg-secondary');
                    return;
                }

                const hours = Math.floor(diff / (1000 * 60 * 60));
                const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((diff % (1000 * 60)) / 1000);

                el.textContent = `${hours}j ${minutes}m ${seconds}s`;
            }

            update();
            setInterval(update, 1000);
        });
    }

    document.addEventListener('DOMContentLoaded', startCountdown);
</script>
@endpush
