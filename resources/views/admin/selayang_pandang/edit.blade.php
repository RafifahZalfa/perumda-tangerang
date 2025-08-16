@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h1 class="mb-4">Edit Selayang Pandang</h1>

        <form action="{{ route('admin.selayang_pandang.update', $selayangPandang->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Judul 1 -->
            <div class="mb-3">
                <label for="judul_1" class="form-label">Judul Pertama</label>
                <input type="text" name="judul_1" class="form-control @error('judul_1') is-invalid @enderror"
                    value="{{ old('judul_1', $selayangPandang->judul_1) }}" required>
                @error('judul_1')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Deskripsi 1 -->
            <div class="mb-3">
                <label for="deskripsi_1" class="form-label">Deskripsi Pertama</label>
                <textarea name="deskripsi_1" class="form-control @error('deskripsi_1') is-invalid @enderror" rows="5"
                    required>{{ old('deskripsi_1', $selayangPandang->deskripsi_1) }}</textarea>
                @error('deskripsi_1')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Judul 2 -->
            <div class="mb-3">
                <label for="judul_2" class="form-label">Judul Kedua</label>
                <input type="text" name="judul_2" class="form-control @error('judul_2') is-invalid @enderror"
                    value="{{ old('judul_2', $selayangPandang->judul_2) }}" required>
                @error('judul_2')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Deskripsi 2 -->
            <div class="mb-3">
                <label for="deskripsi_2" class="form-label">Deskripsi Kedua</label>
                <textarea name="deskripsi_2" class="form-control @error('deskripsi_2') is-invalid @enderror" rows="5"
                    required>{{ old('deskripsi_2', $selayangPandang->deskripsi_2) }}</textarea>
                @error('deskripsi_2')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Menampilkan gambar jika ada -->
<div class="mb-3">
    <label for="current_image" class="form-label">Foto Saat Ini</label>
    @if($selayangPandang->foto_selayang)
        <div>
            <img src="{{ asset('storage/' . $selayangPandang->foto_selayang) }}" alt="Foto Selayang Pandang" class="img-thumbnail" style="max-width: 100px;">
        </div>
        <div>
            <small>Gambar saat ini</small>
        </div>
    @else
        <div><small>Tidak ada gambar saat ini</small></div>
    @endif
</div>

<!-- Input untuk Ganti Foto -->
<div class="mb-3">
    <label for="foto_selayang" class="form-label">Ganti Foto</label>
    <input type="file" name="foto_selayang" id="foto_selayang" class="form-control @error('foto_selayang') is-invalid @enderror" accept="image/jpeg, image/png, image/jpg">
    @error('foto_selayang')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<style>
.save-button {
  background-color: #4a83c4; /* versi terang dari #3a6ea5 */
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
  background-color: #3a6ea5; /* balik ke yang lebih gelap saat hover */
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
