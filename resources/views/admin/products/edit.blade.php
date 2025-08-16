@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4">Edit Produk</h1>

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

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group mb-3">
            <label for="name" class="form-label">Nama Produk</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $product->name) }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="price" class="form-label">Harga (Rp)</label>
            <input type="number" name="price" id="price" class="form-control" value="{{ old('price', $product->price) }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="kategori_id" class="form-label">Kategori</label>
            <select name="kategori_id" id="kategori_id" class="form-control" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach($kategoris as $kategori)
                    <option value="{{ $kategori->id }}" {{ old('kategori_id', $product->kategori_id) == $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group mb-3">
            <label for="stock" class="form-label">Jumlah Stok</label>
            <input type="number" name="stock" id="stock" class="form-control" value="{{ old('stock', $product->stock) }}" min="0" required>
        </div>

        <!-- Gambar Sekarang -->
        <div class="mb-3">
            <label class="form-label">Gambar Sekarang</label>
            @if ($product->image)
                <div>
                    <img src="{{ asset('storage/' . $product->image) }}" width="100" class="img-thumbnail" alt="Gambar Produk">
                </div>
                <div><small>Gambar saat ini</small></div>
            @else
                <div><small>Tidak ada gambar saat ini</small></div>
            @endif
        </div>

        <!-- Input Gambar Baru -->
        <div class="mb-3">
            <label for="image" class="form-label">Ganti Gambar</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*">
            <div class="invalid-feedback">
                Gambar (opsional) harus berupa file jpg, png, atau jpeg.
            </div>
        </div>

        <!-- Tombol Simpan dengan gaya -->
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

        <button type="submit" class="save-button">
            <svg viewBox="0 0 24 24" fill="currentColor">
                <path d="M17 3H5a2 2 0 0 0-2 2v14l4-4h10a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2zM7 9h6v2H7V9zm0 4h4v2H7v-2z"/>
            </svg>
            Simpan
        </button>
    </form>
</div>
@endsection