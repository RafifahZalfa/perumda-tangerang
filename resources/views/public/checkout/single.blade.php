@extends('layouts.layout')

@include('partials.accessibility')

@section('content')
<div class="container py-5">
    <h3 class="mb-4 text-center fw-bold fs-2">Checkout Produk</h3>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row g-4">
        <!-- Form Checkout -->
        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form id="checkout-form" action="{{ route('public.checkout.processSingle') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Penerima</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label">Nomor Telepon</label>
                            <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', $user->phone) }}" required>
                            <div id="phone-error" class="text-danger small d-none mt-1">
                                Nomor telepon harus 10–13 digit angka dan tidak boleh huruf.
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="district" class="form-label">Kecamatan</label>
                            <select name="district" id="district" class="form-select" required>
                                <option value="">-- Pilih Kecamatan --</option>
                             @foreach($districts as $kecamatan)
    <option value="{{ $kecamatan }}" {{ old('district', $user->district) == $kecamatan ? 'selected' : '' }}>
        {{ $kecamatan }}
    </option>
@endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="subdistrict" class="form-label">Kelurahan</label>
                            <select name="subdistrict" id="subdistrict" class="form-select" required>
                                <option value="">-- Pilih Kelurahan --</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="address_detail" class="form-label">Detail Alamat</label>
                            <textarea name="address_detail" class="form-control" rows="2" placeholder="Contoh: Jl. Mawar No.5 RT 03 RW 04">{{ old('address_detail', $user->address_detail) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="quantity" class="form-label">Jumlah (kg/liter)</label>
                            <input type="number" name="quantity" id="quantity" class="form-control" value="{{ old('quantity', 1) }}" min="1" required>
                        </div>

                        <div class="mb-3">
                            <label for="payment_method" class="form-label">Metode Pembayaran</label>
                            <select name="payment_method" id="payment_method" class="form-select" required>
                                <option value="qris" {{ old('payment_method') == 'qris' ? 'selected' : '' }}>QRIS</option>
                                <option value="transfer" {{ old('payment_method') == 'transfer' ? 'selected' : '' }}>Transfer</option>
                                <option value="cod" {{ old('payment_method') == 'cod' ? 'selected' : '' }}>COD</option>
                            </select>
                        </div>

                        <div id="qris-section" class="alert alert-warning d-none">Silakan scan QR setelah checkout.</div>
                        <div id="transfer-section" class="alert alert-warning d-none">Transfer ke BRI 1234-5679-9012-3456 a.n. Perumda Pasar Tangerang</div>
                        <div id="cod-section" class="alert alert-info d-none">Bayar di tempat saat barang diterima.</div>

                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-primary w-100">Checkout Sekarang</button>
                        </div>

                        <a href="{{ route('public.cart.index') }}" class="btn btn-secondary mt-2 w-100">
                            &laquo; Kembali ke Keranjang
                        </a>
                    </form>
                </div>
            </div>
        </div>

        <!-- Ringkasan Pesanan -->
        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-header">Ringkasan Pesanan</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle text-center">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Jumlah</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-start">
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="img-fluid rounded" style="max-width: 70px;">
                                        <span class="ms-2">{{ $product->name }} (1kg/liter)</span>
                                    </td>
                                   <td id="qty-display">1</td>
                                    <td id="produk-total">Rp{{ number_format($product->price, 0, ',', '.') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <ul class="list-group mb-3">
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Subtotal</span>
                            <strong id="produk-total">Rp{{ number_format($product->price, 0, ',', '.') }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Ongkos Kirim</span>
                            <strong>Rp{{ number_format($ongkir, 0, ',', '.') }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Total</span>
                            <strong id="grand-total">Rp{{ number_format($grandTotal, 0, ',', '.') }}</strong>
                        </li>
                    </ul>

                    <div class="alert alert-info small text-center">
                        Pastikan alamat dan kecamatan sesuai. Kami hanya melayani wilayah Kota Tangerang.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


<script>
document.addEventListener('DOMContentLoaded', function() {
    const kelurahanMap = {
        "Ciledug": ["Paninggilan", "Paninggilan Utara", "Parung Serab", "Sudimar Barat", "Sudimara Jaya", "Sudimara Selatan", "Sudimara Timur","Tajur"],
        "Karang Tengah": ["Karang Mulya", "Karang Tengah", "Karang Timur", "Parung Jaya", "Pedurenan", "Pondok Bahar", "Pondok", "Pucung"],
        "Cipondoh": ["Cipondoh","Cipondoh Indah", "Cipondoh Makmur","Gondrong","Kenanga", "Ketapang", "Petir","Poris", "Plawad","Poris Plawad Indah","Poris Plawad Utara"],
        "Pinang": ["Cipete", "Kunciran", "Kunciran Indah", "Kunciran Jaya", "Nerogtog", "Pakojan", "Panunggangan", "Panunggangan Timur", "Panunggangan Utara", "Pinang", "Sudimara Pinang"],
        "Tangerang": ["Babakan", "Buaran Indah", "Cikokol", "Kelapa Indah", "Suka Asih", "Sukarasa", "Sukasari", "Tanah Tinggi"],
        "Karawaci": ["Bojong Jaya", "Bugel","Cimone","Cimone Jaya", "Gerendeng", "Karawaci", "Karawaci Baru", "Koang Jaya", "Margasari", "Nambo Jaya", "Nusa Jaya","Pabuaran", "Pabuaran Tumpeng", "Pasar Baru", "Sukajadi", "Sumur Pacing"],
        "Jatiuwung": ["Alam Jaya", "Gandasari","Jatake", "Keroncong", "Manis Jaya", "Pasir Jaya"],
        "Benda": ["Benda", "Belendung", "Jurumudi", "Jurumudi Baru", "Pajang"],
        "Periuk": ["Gebang Raya", "Gembor", "Periuk", "Periuk Jaya", "Sangiang Jaya"],
        "Neglasari": ["Karang Anyar", "Karangsari", "Kedaung Baru", "Kedaung Wetan", "Mekarsari", "Neglasari", "Selapajang Jaya"],
        "Batuceper": ["Batuceper", "Batujaya", "Batusari", "Kebon Besar", "Poris Gaga", "Poris Gaga Baru", "Poris Jaya"],
        "Cibodas": ["Cibodas", "Cibodasari", "Cibodas Baru", "Jatiuwung", "Panunggangan Barat", "Uwung Jaya"],
        "Larangan": ["Cipadu", "Cipadu Jaya", "Gaga", "Kreo", "Kreo Selatan", "Larangan Indah", "Larangan Selatan", "Larangan Utara"]
    };

    const district = document.getElementById('district');
    const subdistrict = document.getElementById('subdistrict');

    const selectedSubdistrict = "{{ old('subdistrict', $user->subdistrict) }}";

    function populateKelurahan() {
        const kelurahans = kelurahanMap[district.value] || [];
        subdistrict.innerHTML = '<option value="">-- Pilih Kelurahan --</option>';

        kelurahans.forEach(function(kel){
            const opt = document.createElement('option');
            opt.value = kel;
            opt.textContent = kel;
            if (kel === selectedSubdistrict) {
                opt.selected = true;
            }
            subdistrict.appendChild(opt);
        });
    }

    district.addEventListener('change', function(){
        populateKelurahan();
    });

    if (district.value) {
        populateKelurahan();
    }

    // Perhitungan qty
    const qtyInput = document.getElementById('quantity');
    const produkTotal = document.getElementById('produk-total');
    const grandTotal = document.getElementById('grand-total');
    const pricePerKg = {{ $product->price }};
    const ongkir = {{ $ongkir }};

    qtyInput.addEventListener('input', function(){
    const qty = parseInt(this.value) || 1;
    const total = qty * pricePerKg;
    produkTotal.textContent = formatRupiah(total);
    grandTotal.textContent = formatRupiah(total + ongkir);
    document.getElementById('qty-display').textContent = qty + ' kg/liter';
});

    function formatRupiah(angka){
        return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    // Validasi telepon
    const phoneInput = document.getElementById('phone');
    const phoneError = document.getElementById('phone-error');

    phoneInput.addEventListener('input', function(){
        const valid = /^\d{10,13}$/.test(phoneInput.value);
        phoneInput.classList.toggle('is-invalid', !valid);
        phoneError.classList.toggle('d-none', valid);
    });

    document.getElementById('checkout-form').addEventListener('submit', function(e){
        if(!/^\d{10,13}$/.test(phoneInput.value)){
            e.preventDefault();
            phoneInput.classList.add('is-invalid');
            phoneError.classList.remove('d-none');
        }
    });

    // Payment section toggle
    const payment = document.getElementById('payment_method');
    payment.addEventListener('change', function(){
        document.getElementById('qris-section').classList.toggle('d-none', this.value !== 'qris');
        document.getElementById('transfer-section').classList.toggle('d-none', this.value !== 'transfer');
        document.getElementById('cod-section').classList.toggle('d-none', this.value !== 'cod');
    });
    payment.dispatchEvent(new Event('change'));
});
</script>

