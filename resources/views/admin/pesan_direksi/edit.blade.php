@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2>Edit Pesan Direksi</h2>
    <form action="{{ route('admin.pesan_direksi.update', $pesanDireksi) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror" required value="{{ old('nama', $pesanDireksi->nama) }}">
            @error('nama')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Menampilkan gambar jika ada --}}
        <div class="mb-3">
            <label for="current_image" class="form-label">Gambar</label>
            @if($pesanDireksi->foto && file_exists(storage_path('app/public/' . $pesanDireksi->foto)))
                <div>
                    <img src="{{ asset('storage/' . $pesanDireksi->foto) }}" alt="Gambar" class="img-thumbnail" style="max-width: 100px;">
                </div>
                <div>
                    <small>Gambar saat ini</small>
                </div>
            @else
                <div><small>Tidak ada gambar saat ini</small></div>
            @endif
        </div>

        {{-- Input untuk Ganti Gambar --}}
        <div class="mb-3">
            <label for="foto" class="form-label">Ganti Gambar</label>
            <input type="file" name="foto" id="foto" class="form-control @error('foto') is-invalid @enderror" accept="image/jpeg, image/png, image/jpg">
            @error('foto')
                <div class="invalid-feedback">{{ $message }}</div>
            @else
                <div class="invalid-feedback">Gambar (opsional) harus berupa gambar (jpg, png, jpeg).</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="isi" class="form-label">Isi Pesan</label>
            <textarea name="isi" id="isi" rows="5" class="form-control @error('isi') is-invalid @enderror" required>{{ old('isi', $pesanDireksi->isi) }}</textarea>
            @error('isi')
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
