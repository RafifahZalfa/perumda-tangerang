@extends('layouts.layout')

@section('title', 'Checkout')

@include('partials.accessibility')

@section('content')
@php
    $user = auth()->user();
@endphp

<div class="container py-5">
    <h3 class="mb-4 text-center fw-bold fs-2">Checkout Produk</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @elseif(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if(!$user->district || !$user->subdistrict || !$user->address_detail)
        <div class="alert alert-warning">
            Alamat Anda belum lengkap. <a href="{{ route('public.alamat.edit') }}" class="btn btn-sm btn-outline-primary ms-2">Lengkapi Sekarang</a>
        </div>
    @endif

    <form id="checkout-form" action="{{ route('public.cart.processCheckout') }}" method="POST">
        @csrf
        <div class="row">
            {{-- Informasi Pembeli --}}
            <div class="col-md-6">
                <h5>Informasi Pembeli</h5>
                <table class="table table-bordered">
                    <tr>
                        <th style="width: 30%;">Nama</th>
                        <td>
                            <input type="text" name="name" id="name" class="form-control" required value="{{ old('name', $user->name) }}">
                        </td>
                    </tr>
                    <tr>
                        <th>Kota</th>
                        <td>
                            <input type="text" class="form-control" value="Kota Tangerang" readonly>
                            <input type="hidden" name="city" value="Kota Tangerang">
                        </td>
                    </tr>
                    <tr>
                        <th>Kecamatan</th>
                        <td>
                            <select name="district" id="district" class="form-control" required>
                                <option value="">-- Pilih Kecamatan --</option>
                                @foreach(['Ciledug', 'Karang Tengah', 'Cipondoh', 'Pinang', 'Tangerang', 'Karawaci', 'Jatiuwung', 'Benda', 'Periuk', 'Neglasari', 'Batuceper', 'Larangan'] as $kecamatan)
                                    <option value="{{ $kecamatan }}" {{ old('district', $user->district) == $kecamatan ? 'selected' : '' }}>{{ $kecamatan }}</option>
                                @endforeach
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th>Kelurahan</th>
                        <td>
                            <select name="subdistrict" id="subdistrict" class="form-control" required>
                                <option value="">-- Pilih Kelurahan --</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th>Detail Alamat</th>
                        <td>
                            <textarea name="address" id="address" class="form-control" required>{{ old('address', $user->address_detail) }}</textarea>
                        </td>
                    </tr>
                    <tr>
                        <th>Nomor Telepon</th>
                        <td>
                            <input type="text" name="phone" id="phone" class="form-control" required value="{{ old('phone', $user->phone) }}">
                            <div id="phone-error" class="invalid-feedback text-danger" style="display: none;">Nomor telepon harus 10–13 digit angka.</div>
                        </td>
                    </tr>
                    <tr>
                        <th>Metode Pembayaran</th>
                        <td>
                            <select name="payment_method" id="payment_method" class="form-control" required>
                                <option value="qris" {{ old('payment_method') == 'qris' ? 'selected' : '' }}>QRIS</option>
                                <option value="transfer" {{ old('payment_method') == 'transfer' ? 'selected' : '' }}>Transfer</option>
                                <option value="cod" {{ old('payment_method') == 'cod' ? 'selected' : '' }}>COD (Bayar di Tempat)</option>
                            </select>
                        </td>
                    </tr>
                </table>

                {{-- QRIS --}}
                <div class="mt-4 text-center" id="qris-section">
                    <p class="mt-3 fw-bold text-danger">
                        Nominal yang harus dibayar:<br>
                        Rp {{ number_format($grandTotal ?? 0, 0, ',', '.') }}
                    </p>
                </div>

                {{-- TRANSFER --}}
                <div id="transfer-section" class="mt-4 d-none"></div>

                {{-- COD --}}
                <div id="cod-section" class="alert alert-info mt-4 text-center d-none">
                    <strong>COD:</strong> Anda akan membayar saat barang diterima.
                </div>
            </div>

            {{-- Rincian Belanja --}}
<div class="col-md-6">
    <h5>Rincian Belanja</h5>
    <ul class="list-group">
        @foreach($items as $item)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    @if(!empty($item['image']))
                        <img src="{{ asset('storage/' . ltrim($item['image'], '\\/')) }}" alt="{{ $item['name'] ?? 'produk' }}" style="max-width: 60px; max-height: 60px; object-fit: contain; margin-right: 10px;">
                    @endif
                    <div>{{ $item['name'] ?? 'Produk' }} ({{ $item['quantity'] ?? 1 }}kg/liter)</div>
                </div>
                <span>Rp {{ number_format(($item['price'] ?? 0) * ($item['quantity'] ?? 1), 0, ',', '.') }}</span>
            </li>
        @endforeach
        <li class="list-group-item d-flex justify-content-between">
            <span>Subtotal</span>
            <strong>Rp {{ number_format($total ?? 0, 0, ',', '.') }}</strong>
        </li>
        <li class="list-group-item d-flex justify-content-between">
            <span>Ongkos Kirim</span>
            <strong>Rp {{ number_format($ongkir ?? 0, 0, ',', '.') }}</strong>
        </li>
        <li class="list-group-item d-flex justify-content-between">
            <span>Total Bayar</span>
            <strong class="text-success">Rp {{ number_format($grandTotal ?? 0, 0, ',', '.') }}</strong>
        </li>
    </ul>
    
    <div class="alert alert-info small text-center">
                        Pastikan alamat dan kecamatan sesuai. Kami hanya melayani wilayah Kota Tangerang.
                    </div>
                    
    {{-- Tombol Checkout --}}
    <button type="submit" class="btn btn-success mt-4 w-100" id="checkout-button">
        <span id="checkout-text">Checkout</span>
    </button>

    {{-- Tombol Kembali ke Keranjang --}}
    <a href="{{ route('public.cart.index') }}" class="btn btn-secondary mt-2 w-100">
        &laquo; Kembali ke Keranjang
    </a>
</div>


<script>
const kelurahanByKecamatan = {
    "Ciledug": ["Paninggilan", "Paninggilan Utara", "Parung Serab", "Sudimar Barat", "Sudimara Jaya", "Sudimara Selatan", "Sudimara Timur", "Tajur"],
    "Karang Tengah": ["Karang Mulya", "Karang Tengah", "Karang Timur", "Parung Jaya", "Pedurenan", "Pondok Bahar", "Pondok", "Pucung"],
    "Cipondoh": ["Cipondoh", "Cipondoh Indah", "Cipondoh Makmur", "Gondrong", "Kenanga", "Ketapang", "Petir", "Poris", "Plawad", "Poris Plawad Indah", "Poris Plawad Utara"],
    "Pinang": ["Cipete", "Kunciran", "Kunciran Indah", "Kunciran Jaya", "Nerogtog", "Pakojan", "Panunggangan", "Panunggangan Timur", "Panunggangan Utara", "Pinang", "Sudimara Pinang"],
    "Tangerang": ["Babakan", "Buaran Indah", "Cikokol", "Kelapa Indah", "Suka Asih", "Sukarasa", "Sukasari", "Tanah Tinggi"],
    "Karawaci": ["Bojong Jaya", "Bugel", "Cimone", "Cimone Jaya", "Gerendeng", "Karawaci", "Karawaci Baru", "Koang Jaya", "Margasari", "Nambo Jaya", "Nusa Jaya", "Pabuaran", "Pabuaran Tumpeng", "Pasar Baru", "Sukajadi", "Sumur Pacing"],
    "Jatiuwung": ["Alam Jaya", "Gandasari", "Jatake", "Keroncong", "Manis Jaya", "Pasir Jaya"],
    "Benda": ["Benda", "Belendung", "Jurumudi", "Jurumudi Baru", "Pajang"],
    "Periuk": ["Gebang Raya", "Gembor", "Periuk", "Periuk Jaya", "Sangiang Jaya"],
    "Neglasari": ["Karang Anyar", "Karangsari", "Kedaung Baru", "Kedaung Wetan", "Mekarsari", "Neglasari", "Selapajang Jaya"],
    "Batuceper": ["Batuceper", "Batujaya", "Batusari", "Kebon Besar", "Poris Gaga", "Poris Gaga Baru", "Poris Jaya"],
    "Cibodas": ["Cibodas", "Cibodasari", "Cibodas Baru", "Jatiuwung", "Panunggangan Barat", "Uwung Jaya"],
    "Larangan": ["Cipadu", "Cipadu Jaya", "Gaga", "Kreo", "Kreo Selatan", "Larangan Indah", "Larangan Selatan", "Larangan Utara"]
};


const districtSelect = document.getElementById('district');
const subdistrictSelect = document.getElementById('subdistrict');
const paymentSelect = document.getElementById('payment_method');
const qrisSection = document.getElementById('qris-section');
const codSection = document.getElementById('cod-section');
const transferSection = document.getElementById('transfer-section');
const phoneInput = document.getElementById('phone');
const phoneError = document.getElementById('phone-error');
const form = document.getElementById('checkout-form');

// Load kelurahan
districtSelect.addEventListener('change', function () {
    const kelurahans = kelurahanByKecamatan[this.value] || [];
    subdistrictSelect.innerHTML = '<option value="">-- Pilih Kelurahan --</option>';
    kelurahans.forEach(kel => {
        const option = document.createElement('option');
        option.value = kel;
        option.textContent = kel;
        if (kel === "{{ old('subdistrict', $user->subdistrict) }}") option.selected = true;
        subdistrictSelect.appendChild(option);
    });
});

window.addEventListener('DOMContentLoaded', () => {
    if (districtSelect.value) {
        districtSelect.dispatchEvent(new Event('change'));
    }
    paymentSelect.dispatchEvent(new Event('change'));
});

paymentSelect.addEventListener('change', function () {
    qrisSection.classList.toggle('d-none', this.value !== 'qris');
    codSection.classList.toggle('d-none', this.value !== 'cod');
    transferSection.classList.toggle('d-none', this.value !== 'transfer');
});

phoneInput.addEventListener('input', () => {
    phoneError.style.display = /^\d{10,13}$/.test(phoneInput.value.trim()) ? 'none' : 'block';
});

form.addEventListener('submit', function (e) {
    const phone = phoneInput.value.trim();
    if (!/^\d{10,13}$/.test(phone)) {
        phoneError.style.display = 'block';
        e.preventDefault();
        return;
    }

});
</script>
@endsection
