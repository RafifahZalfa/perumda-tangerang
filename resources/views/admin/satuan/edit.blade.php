@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Edit Satuan</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.satuan.update', $satuan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nama_satuan" class="form-label">Nama Satuan</label>
            <input type="text" name="nama_satuan" id="nama_satuan"
                   value="{{ old('nama_satuan', $satuan->nama_satuan) }}"
                   class="form-control" required>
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
