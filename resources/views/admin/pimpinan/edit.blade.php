@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1>Edit Pimpinan</h1>
    <form action="{{ route('admin.pimpinan.update', $pimpinan->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" value="{{ $pimpinan->nama }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Jabatan</label>
            <input type="text" name="jabatan" value="{{ $pimpinan->jabatan }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Motivasi</label>
            <textarea name="motivasi" class="form-control" required>{{ $pimpinan->motivasi }}</textarea>
        </div>

        <!-- Menampilkan gambar jika ada -->
        <div class="mb-3">
            <label for="current_image" class="form-label">Foto Saat Ini</label>
            @if($pimpinan->foto)
                <div>
                    <img src="{{ asset('storage/' . $pimpinan->foto) }}" alt="Foto Pimpinan" class="img-thumbnail" style="max-width: 100px;">
                </div>
            @else
                <div><small>Tidak ada foto saat ini</small></div>
            @endif
        </div>

        <!-- Input untuk Ganti Foto -->
        <div class="mb-3">
            <label for="foto" class="form-label">Ganti Foto</label>
            <input type="file" name="foto" id="foto" class="form-control" accept="image/jpeg, image/png, image/jpg">
            <div class="invalid-feedback">
                Gambar (opsional) harus berupa gambar (jpg, png, jpeg).
            </div>
        </div>

        <!-- Tombol Simpan -->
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
