@extends('layouts.layout')
@section('title', 'Alamat')
@include('partials.accessibility')

@section('content')
<style>
    .alamat-wrapper {
        max-width: 1100px;
        margin: 60px auto;
        padding: 0 20px;
        color: black;
    }
    .alamat-title h3 {
        font-weight: 700;
        font-size: 1.9rem;
        color: black;
        position: relative;
        padding-bottom: 6px;
    }
    .alamat-title h3::after {
        content: '';
        width: 50px;
        height: 3px;
        background-color: #aaa;
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        border-radius: 2px;
    }
    .alamat-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
    }
    .user-info, .form-alamat {
        background: #fff;
        border-radius: 10px;
        border: 1px solid #e0e0e0;
        padding: 30px;
    }
    .info-row {
        margin-bottom: 12px;
        display: flex;
        gap: 10px;
    }
    .info-row strong {
        width: 120px;
    }
    .info-box {
        flex: 1;
        background: #f1f1f1;
        padding: 8px 12px;
        border-radius: 6px;
    }
    label {
        font-weight: 600;
        color: black;
    }
    .form-control {
        margin-bottom: 15px;
    }
    .btn-submit {
        background: #444;
        color: white;
        padding: 10px 24px;
        border-radius: 30px;
        border: none;
    }
    .btn-submit:hover {
        background: #222;
    }
    .is-invalid {
        border-color: red;
    }
    .error-msg {
        color: red;
        font-size: 0.9rem;
        margin-top: -10px;
        margin-bottom: 10px;
    }

    @media (max-width: 600px) {
        .alamat-wrapper {
            padding: 0 10px;
            margin: 30px auto;
        }
        .alamat-title h3 {
            font-size: 1.6rem;
        }
        .alamat-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }
        .user-info, .form-alamat {
            padding: 20px;
            font-size: 1.05rem;
            border-radius: 12px;
        }
        .info-row {
            flex-direction: column;
            gap: 6px;
        }
        .info-row strong {
            width: auto;
            font-size: 1rem;
        }
        .info-box {
            font-size: 1rem;
            padding: 10px 12px;
        }
        .form-control {
            font-size: 1rem;
            padding: 10px 12px;
        }
        .btn-submit {
            font-size: 1.1rem;
            padding: 12px;
        }
    }
</style>

<div class="alamat-wrapper">
    <div class="alamat-title text-center mb-4">
        <h3>Alamat Saya</h3>
        <p class="text-muted mt-1">Alamat hanya berlaku untuk wilayah Kota Tangerang</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success text-center mb-4">{{ session('success') }}</div>
    @endif

    <div class="alamat-grid">
        {{-- Kiri - Info Akun --}}
        <div class="user-info">
            <h5>Informasi Akun</h5>
            <div class="info-row"><strong>Nama</strong><div class="info-box">{{ $user->name }}</div></div>
            <div class="info-row"><strong>Telepon</strong><div class="info-box">{{ $user->phone }}</div></div>
            <div class="info-row"><strong>Kecamatan</strong><div class="info-box">{{ $user->district }}</div></div>
            <div class="info-row"><strong>Kelurahan</strong><div class="info-box">{{ $user->subdistrict }}</div></div>
            <div class="info-row"><strong>Alamat</strong><div class="info-box">{{ $user->address_detail }}</div></div>
        </div>

        {{-- Kanan - Form Edit --}}
        <form action="{{ route('public.alamat.update') }}" method="POST" class="form-alamat" id="alamat-form">
            @csrf

            <label>Nama Penerima</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>

            <label>Nomor Telepon</label>
            <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', $user->phone) }}" required>
            <small class="text-danger fw-semibold d-block mb-2">* No WhatsApp wajib saat checkout</small>
            <div id="phone-error" class="error-msg" style="display:none;">Nomor telepon wajib 10-13 digit angka.</div>

            <label>Kecamatan</label>
            <select name="district" id="district" class="form-control" required>
                <option value="">-- Pilih Kecamatan --</option>
                @foreach([
                    'Ciledug', 'Karang Tengah', 'Cipondoh', 'Pinang', 'Tangerang',
                    'Karawaci', 'Jatiuwung', 'Benda', 'Periuk', 'Neglasari',
                    'Batuceper', 'Larangan'
                ] as $kecamatan)
                    <option value="{{ $kecamatan }}" {{ $user->district == $kecamatan ? 'selected' : '' }}>
                        {{ $kecamatan }}
                    </option>
                @endforeach
            </select>

            <label>Kelurahan</label>
            <select name="subdistrict" id="subdistrict" class="form-control" required>
                <option value="{{ $user->subdistrict }}">{{ $user->subdistrict }}</option>
            </select>

            <label>Detail Alamat (Sertakan RT / RW)</label>
            <textarea name="address_detail" class="form-control" rows="3" required placeholder="Contoh: Jl. Melati No.5 RT 03 RW 04">{{ old('address_detail', $user->address_detail) }}</textarea>

            <button type="submit" class="btn-submit mt-3 w-100">Simpan Alamat</button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const kelurahanMap = {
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
        "Larangan": ["Cipadu", "Cipadu Jaya", "Gaga", "Kreo", "Kreo Selatan", "Larangan Indah", "Larangan Selatan", "Larangan Utara"]
    };

    const districtSelect = document.getElementById('district');
    const subdistrictSelect = document.getElementById('subdistrict');
    const selectedSubdistrict = "{{ old('subdistrict', $user->subdistrict) }}";

    function updateKelurahan() {
        const kec = districtSelect.value;
        const kelurahans = kelurahanMap[kec] || [];
        subdistrictSelect.innerHTML = '<option value="">-- Pilih Kelurahan --</option>';
        kelurahans.forEach(function (kel) {
            const opt = document.createElement('option');
            opt.value = kel;
            opt.textContent = kel;
            if (kel === selectedSubdistrict) opt.selected = true;
            subdistrictSelect.appendChild(opt);
        });
    }

    districtSelect.addEventListener('change', updateKelurahan);
    if (districtSelect.value) updateKelurahan();

    // Validasi nomor telepon
    const phoneInput = document.getElementById('phone');
    const phoneError = document.getElementById('phone-error');

    phoneInput.addEventListener('input', function () {
        const val = this.value;
        if (/^\d{10,13}$/.test(val)) {
            this.classList.remove('is-invalid');
            phoneError.style.display = 'none';
        } else {
            this.classList.add('is-invalid');
            phoneError.style.display = 'block';
        }
    });

    document.getElementById('alamat-form').addEventListener('submit', function (e) {
        if (!/^\d{10,13}$/.test(phoneInput.value)) {
            e.preventDefault();
            phoneInput.classList.add('is-invalid');
            phoneError.style.display = 'block';
        }
    });
});
</script>
@endsection
