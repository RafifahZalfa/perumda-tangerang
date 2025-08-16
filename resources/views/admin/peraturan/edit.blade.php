@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Peraturan</h2>
    <form action="{{ route('admin.peraturan.update', $peraturan) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="judul" value="{{ $peraturan->judul }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal" value="{{ $peraturan->tanggal }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Ganti PDF (opsional)</label>
            <input type="file" name="pdf" class="form-control" accept="application/pdf">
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
