@extends('layouts.layout')

@include('partials.accessibility')

@section('content')
<div class="container mt-4">
    <h2>{{ $product->name }}</h2>
    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" width="300">
    <p>Harga: Rp {{ number_format($product->price, 0, ',', '.') }}/kg</p>
    <p>{{ $product->description }}</p>

    {{-- Link untuk kembali ke daftar produk --}}
    <a href="{{ route('public.products.index') }}" class="btn btn-secondary mb-3">Kembali ke Produk</a>

    {{-- Link ke halaman checkout single produk --}}
    <a href="{{ route('public.checkout.show', $product->id) }}" class="btn btn-success">Beli Sekarang</a>
</div>
@endsection
