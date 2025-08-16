@extends('layouts.layout')

@include('partials.accessibility')

@section('content')
<div class="container mt-5">
    <h3 class="text-center">Checkout</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @elseif(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('public.cart.processCheckout') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Nama Penerima</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label for="address" class="form-label">Alamat (hanya wilayah Kota Tangerang)</label>
            <textarea name="address" id="address" class="form-control" required>{{ old('address') }}</textarea>
            @error('address') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label for="phone" class="form-label">Nomor Telepon</label>
            <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone') }}" required>
            @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label for="payment_method" class="form-label">Metode Pembayaran</label>
            <select name="payment_method" id="payment_method" class="form-control" required>
                <option value="qris" {{ old('payment_method') == 'qris' ? 'selected' : '' }}>QRIS</option>
                <option value="cod" {{ old('payment_method') == 'cod' ? 'selected' : '' }}>COD</option>
            </select>
            @error('payment_method') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <h5>Rincian Belanja</h5>
        @php
            $totalAmount = 0;
        @endphp

        <ul class="list-group mb-3">
            @forelse($items as $item)
                @php
                    $subtotal = $item['price'] * $item['quantity'];
                    $totalAmount += $subtotal;
                @endphp
                <li class="list-group-item d-flex justify-content-between">
                    {{ $item['name'] }} ({{ $item['quantity'] }}x)
                    <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                </li>
            @empty
                <li class="list-group-item">Keranjang kosong</li>
            @endforelse
        </ul>

        <h5>Total: Rp {{ number_format($totalAmount, 0, ',', '.') }}</h5>

        <button type="submit" class="btn btn-success mt-3 w-100">Konfirmasi Pembelian</button>
    </form>
</div>
@endsection
