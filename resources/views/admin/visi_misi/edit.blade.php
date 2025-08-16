@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Edit Visi & Misi</h1>

    <form action="{{ route('admin.visi_misi.update', $visiMisi->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group mb-3">
            <label>Judul 1</label>
            <input type="text" name="judul_1" class="form-control" value="{{ old('judul_1', $visiMisi->judul_1) }}" required>
        </div>

        <div class="form-group mb-3">
            <label>Deskripsi 1</label>
            <textarea name="deskripsi_1" rows="4" class="form-control" required>{{ old('deskripsi_1', $visiMisi->deskripsi_1) }}</textarea>
        </div>

        <div class="form-group mb-3">
            <label>Judul 2</label>
            <input type="text" name="judul_2" class="form-control" value="{{ old('judul_2', $visiMisi->judul_2) }}" required>
        </div>

        <div class="form-group mb-3">
            <label>Deskripsi 2</label>
            <textarea name="deskripsi_2" rows="4" class="form-control" required>{{ old('deskripsi_2', $visiMisi->deskripsi_2) }}</textarea>
        </div>

        <!-- Tampilkan gambar saat ini -->
        <div class="mb-3">
            <label for="foto_visimisi" class="form-label">Gambar</label>
            @if($visiMisi->foto_visimisi)
                <div>
                    <img src="{{ asset('storage/' . $visiMisi->foto_visimisi) }}" alt="Gambar" class="img-thumbnail" style="max-width: 100px;">
                </div>
                <div>
                    <small>Gambar saat ini</small>
                </div>
            @else
                <div><small>Tidak ada gambar saat ini</small></div>
            @endif
        </div>

        <!-- Input untuk mengganti gambar -->
        <div class="mb-4">
            <label for="foto_visimisi" class="form-label">Ganti Gambar</label>
            <input type="file" name="foto_visimisi" id="foto_visimisi" class="form-control" accept="image/jpeg, image/png, image/jpg">
            <div class="invalid-feedback">
                Gambar (opsional) harus berupa gambar (jpg, png, jpeg).
            </div>
        </div>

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

        <button class="save-button">
            <svg viewBox="0 0 24 24" fill="currentColor">
                <path d="M17 3H5a2 2 0 0 0-2 2v14l4-4h10a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2zM7 9h6v2H7V9zm0 4h4v2H7v-2z"/>
            </svg>
            Simpan
        </button>
    </form>
</div>
@endsection
