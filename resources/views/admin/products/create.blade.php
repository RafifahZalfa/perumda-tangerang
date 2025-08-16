@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Tambah Produk</h1>

    {{-- Tampilkan pesan error validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach 
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        @csrf

        <div class="form-group mb-3">
            <label for="name">Nama Produk</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" class="form-control" required>
            <div class="invalid-feedback">Nama produk diperlukan.</div>
        </div>

        <div class="form-group mb-3">
            <label for="price">Harga (Rp)</label>
            <input type="number" name="price" id="price" value="{{ old('price') }}" class="form-control" required>
            <div class="invalid-feedback">Harga produk diperlukan.</div>
        </div>

        <div class="form-group mb-3">
            <label for="kategori_id">Kategori</label>
            <select name="kategori_id" id="kategori_id" class="form-control" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach($kategoris as $kategori)
                    <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->nama_kategori }}
                    </option>
                @endforeach
            </select>
            <div class="invalid-feedback">Kategori harus dipilih.</div>
        </div>

        <div class="form-group mb-3">
            <label for="stock">Jumlah Stok</label>
            <input type="number" name="stock" id="stock" value="{{ old('stock') }}" class="form-control" required min="0">
            <div class="invalid-feedback">Jumlah stok harus diisi.</div>
        </div>

        <div class="form-group mb-4">
            <label for="image">Gambar Produk</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*" required>
            <div class="invalid-feedback">Gambar produk diperlukan.</div>
        </div>

        {{-- Styling khusus tombol simpan --}}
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

        {{-- Tombol Simpan --}}
        <button type="submit" class="save-button">
            <svg viewBox="0 0 24 24" fill="currentColor">
                <path d="M17 3H5a2 2 0 0 0-2 2v14l4-4h10a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2zM7 9h6v2H7V9zm0 4h4v2H7v-2z"/>
            </svg>
            Simpan
        </button>
    </form>
</div>
@endsection

@section('scripts')
<script>
    // Validasi form Bootstrap 5
    (function () {
        'use strict'
        var forms = document.querySelectorAll('.needs-validation')
        Array.prototype.slice.call(forms)
            .forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }
                    form.classList.add('was-validated')
                }, false)
            })
    })()
</script>
@endsection