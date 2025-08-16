@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Edit Galeri</h1>

    <form method="POST" enctype="multipart/form-data" action="{{ route('admin.galeri.update', $galeri->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3" required>{{ $galeri->deskripsi }}</textarea>
        </div>

        <div class="mb-3">
            <label>Foto Sampul Saat Ini</label><br>
            <img src="{{ asset('storage/' . $galeri->foto_sampul) }}" width="150" class="img-thumbnail mb-2">
            <input type="file" name="foto_sampul" class="form-control">
        </div>

        <div class="mb-3">
            <label>Tambah Foto Album Baru (opsional)</label>
            <input type="file" name="foto_album[]" multiple class="form-control">
        </div>

        <hr>

        <h4>Foto Album</h4>
        <div class="row">
            @foreach($galeri->album_photos as $foto)
                <div class="col-md-2 mb-3">
                    <img src="{{ asset('storage/' . $foto->foto) }}" class="img-fluid img-thumbnail">
                </div>
            @endforeach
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