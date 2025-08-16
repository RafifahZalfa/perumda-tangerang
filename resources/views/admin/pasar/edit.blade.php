@extends('layouts.app')

@section('title', 'Edit Pasar')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Edit Pasar</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.pasar.update', $pasar->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">
            {{-- Kolom Kiri --}}
            <div class="col-lg-6">
                <div class="form-group mb-3">
                    <label for="nama_pasar">Nama Pasar</label>
                    <input type="text" name="nama_pasar" class="form-control" value="{{ old('nama_pasar', $pasar->nama_pasar) }}" required>
                </div>

                <div class="form-group mb-3">
                    <label for="lokasi">Lokasi</label>
                    <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi', $pasar->lokasi) }}" required>
                </div>

                <div class="form-group mb-3">
                    <label for="luas_lahan">Luas Lahan (m²)</label>
                    <input type="number" name="luas_lahan" class="form-control" value="{{ old('luas_lahan', $pasar->luas_lahan) }}">
                </div>

                <div class="form-group mb-3">
                    <label for="luas_bangunan">Luas Bangunan (m²)</label>
                    <input type="number" name="luas_bangunan" class="form-control" value="{{ old('luas_bangunan', $pasar->luas_bangunan) }}">
                </div>

                <div class="form-group mb-3">
                    <label for="status">Status</label>
                    <input type="text" name="status" class="form-control" value="{{ old('status', $pasar->status) }}">
                </div>

                <div class="form-group mb-3">
                    <label for="pemilik">Pemilik</label>
                    <input type="text" name="pemilik" class="form-control" value="{{ old('pemilik', $pasar->pemilik) }}">
                </div>

                <div class="form-group mb-3">
                    <label for="dikelola">Dikelola</label>
                    <input type="text" name="dikelola" class="form-control" value="{{ old('dikelola', $pasar->dikelola) }}">
                </div>

                <div class="form-group mb-3">
                    <label for="jumlah_kios">Jumlah Kios</label>
                    <input type="number" name="jumlah_kios" class="form-control" value="{{ old('jumlah_kios', $pasar->jumlah_kios) }}">
                </div>
            </div>

            {{-- Kolom Kanan --}}
            <div class="col-lg-6">
                <div class="form-group mb-3">
                    <label for="jumlah_los">Jumlah Los</label>
                    <input type="number" name="jumlah_los" class="form-control" value="{{ old('jumlah_los', $pasar->jumlah_los) }}">
                </div>

                <div class="form-group mb-3">
                    <label for="kapasitas">Jumlah Lapak</label>
                    <input type="number" name="kapasitas" class="form-control" value="{{ old('kapasitas', $pasar->kapasitas) }}" required>
                </div>

                <div class="form-group mb-3">
                    <label for="total_ruang_dagang">Total Ruang Dagang</label>
                    <input type="number" name="total_ruang_dagang" class="form-control" value="{{ old('total_ruang_dagang', $pasar->total_ruang_dagang) }}">
                </div>

                <div class="form-group mb-3">
                    <label for="jumlah_pkl_luar">Jumlah PKL Luar</label>
                    <input type="number" name="jumlah_pkl_luar" class="form-control" value="{{ old('jumlah_pkl_luar', $pasar->jumlah_pkl_luar) }}">
                </div>

                <div class="form-group mb-3">
                    <label for="latitude">Latitude</label>
                    <input type="text" name="latitude" class="form-control" value="{{ old('latitude', $pasar->latitude) }}" required>
                </div>

                <div class="form-group mb-3">
                    <label for="longitude">Longitude</label>
                    <input type="text" name="longitude" class="form-control" value="{{ old('longitude', $pasar->longitude) }}" required>
                </div>

                <div class="form-group mb-3">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4">{{ old('deskripsi', $pasar->deskripsi) }}</textarea>
                </div>

                <div class="form-group mb-3">
                    <label for="foto_pasar">Gambar</label>
                    @if($pasar->foto_pasar)
                        <div>
                            <img src="{{ asset('storage/' . $pasar->foto_pasar) }}" alt="Gambar" class="img-thumbnail mb-2" style="max-width: 100px;">
                        </div>
                        <small>Gambar saat ini</small>
                    @endif
                    <input type="file" name="foto_pasar" class="form-control mt-2" accept="image/jpeg,image/png,image/jpg">
                </div>
            </div>
        </div>

        <div class="text-end">
            <button type="submit" class="save-button mt-3">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M17 3H5a2 2 0 0 0-2 2v14l4-4h10a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2zM7 9h6v2H7V9zm0 4h4v2H7v-2z"/>
                </svg>
                Simpan
            </button>
        </div>
    </form>
</div>

{{-- Tombol style --}}
<style>
    .save-button {
        background-color: #4a83c4;
        color: white;
        border: none;
        padding: 8px 14px;
        font-size: 0.875rem;
        border-radius: 6px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: background-color 0.3s ease;
    }

    .save-button:hover {
        background-color: #3a6ea5;
    }

    .save-button svg {
        width: 16px;
        height: 16px;
        transition: transform 0.3s ease;
    }

    .save-button:hover svg {
        transform: rotate(-10deg) scale(1.05);
    }
</style>
@endsection
