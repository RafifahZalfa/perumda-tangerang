@extends('layouts.app')

@section('content')
    <h1 class="my-4">Edit Kegiatan</h1>
    <form action="{{ route('admin.event.update', $event->id) }}" method="POST" class="needs-validation" novalidate enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Nama Event -->
        <div class="mb-3">
            <label for="title" class="form-label">Nama </label>
            <input type="text" name="title" id="title" value="{{ old('title', $event->title) }}" class="form-control" required>
            <div class="invalid-feedback">
                Nama diperlukan.
            </div>
        </div>

        <!-- Deskripsi Event -->
        <div class="mb-3">
            <label for="description" class="form-label">Deskripsi </label>
            <textarea name="description" id="description" class="form-control" rows="3" required>{{ old('description', $event->description) }}</textarea>
            <div class="invalid-feedback">
                Deskripsi diperlukan.
            </div>
        </div>

        <!-- Tanggal dan Waktu Event -->
        <div class="mb-3">
            <label for="event_date" class="form-label">Tanggal dan Waktu </label>
            <input type="datetime-local" name="event_date" id="event_date" 
                value="{{ old('event_date', $event->event_date ? \Carbon\Carbon::parse($event->event_date)->format('Y-m-d\TH:i') : '') }}" 
                class="form-control" required>
            <div class="invalid-feedback">
                Tanggal dan waktu diperlukan.
            </div>
        </div>

        <!-- Lokasi Event -->
        <div class="mb-3">
            <label for="location" class="form-label">Lokasi </label>
            <input type="text" name="location" id="location" value="{{ old('location', $event->location) }}" class="form-control" required>
            <div class="invalid-feedback">
                Lokasi diperlukan.
            </div>
        </div>

    <!-- Menampilkan gambar jika ada -->
    <div class="mb-3">
        <label for="current_image" class="form-label">Gambar</label>
        @if($event->image_path)
            <div>
                <img src="{{ asset('storage/' . $event->image_path) }}" alt="Gambar" class="img-thumbnail"
                    style="max-width: 100px;">
            </div>
            <div>
                <small>Gambar saat ini</small>
            </div>
        @else
            <div><small>Tidak ada gambar saat ini</small></div>
        @endif
    </div>


        <!-- Input untuk Ganti Foto Event -->
        <div class="mb-3">
            <label for="image_path" class="form-label">Ganti Gambar</label>
            <input type="file" name="image_path" id="image_path" class="form-control" accept="image/jpeg, image/png, image/jpg">
            <div class="invalid-feedback">
                Gambar (opsional) harus berupa gambar (jpg, png, jpeg).
            </div>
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
@endsection

@section('scripts')
    <script>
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
