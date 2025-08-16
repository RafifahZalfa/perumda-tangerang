@extends('layouts.layout')

@section('title', 'Pimpinan Perumda Pasar Kota Tangerang')

@include('partials.accessibility')

@section('content')
<div class="container mt-1 mb-2">
    <h2 class="text-center fw-bold mb-2">Nama Pimpinan</h2>

    <div class="row gx-3 gy-4 justify-content-center">
        @if(isset($pimpinans) && $pimpinans->count())
            @foreach($pimpinans as $p)
            <div class="col-12 col-sm-6 col-md-3 d-flex">
                <div class="card shadow-sm w-100 border-0 rounded-4" style="font-size: 0.85rem;">
                    <a href="#"
                       class="text-decoration-none text-dark"
                       data-bs-toggle="modal"
                       data-bs-target="#pimpinanModal"
                       data-bs-nama="{{ $p->nama }}"
                       data-bs-jabatan="{{ $p->jabatan }}"
                       data-bs-motivasi="{{ $p->motivasi }}"
                       data-bs-image="{{ $p->foto ? asset('storage/' . $p->foto) : asset('images/default-profile.jpg') }}"
                       data-bs-tanggal_upload="{{ \Carbon\Carbon::parse($p->created_at)->translatedFormat('d F Y') }}">
                        <img src="{{ $p->foto ? asset('storage/' . $p->foto) : asset('images/default-profile.jpg') }}"
                             alt="{{ $p->nama }}"
                             class="card-img-top rounded-top-4"
                             style="height: 220px; object-fit: cover;">
                        <div class="card-body text-center py-2">
                            <h6 class="card-title mb-1">{{ $p->nama }}</h6>
                            <p class="text-muted mb-0">{{ $p->jabatan }}</p>
                        </div>
                    </a>
                </div>
            </div>
            @endforeach
        @else
            <p class="text-center text-secondary">Data pimpinan belum tersedia.</p>
        @endif
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="pimpinanModal" tabindex="-1" aria-labelledby="pimpinanModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content rounded-4 shadow">
      <div class="modal-header">
        <h5 class="modal-title" id="pimpinanModalLabel"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row g-4">
          <div class="col-md-6 d-flex align-items-center justify-content-center">
            <img src="" id="pimpinanImage" class="img-fluid rounded-4 shadow-sm mx-auto d-block" alt="" style="max-height: 300px; object-fit: cover;">
          </div>
          <div class="col-md-6">
            <h6 class="fw-bold text-primary">Jabatan</h6>
            <p id="pimpinanJabatan" class="text-muted" style="font-size: 1rem;"></p>

            <h6 class="fw-bold text-warning mt-3">Motivasi</h6>
            <blockquote class="blockquote mb-2">
              <p id="pimpinanMotivasi" class="fst-italic text-muted" style="text-align: justify; font-size: 1rem;"></p>
            </blockquote>

            <small class="text-muted" id="pimpinanTanggalUpload"></small>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('pimpinanModal');

    modal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        modal.querySelector('#pimpinanModalLabel').textContent = button.dataset.bsNama;
        modal.querySelector('#pimpinanJabatan').textContent = button.dataset.bsJabatan;
        modal.querySelector('#pimpinanMotivasi').textContent = button.dataset.bsMotivasi;
        modal.querySelector('#pimpinanImage').src = button.dataset.bsImage;
        modal.querySelector('#pimpinanImage').alt = button.dataset.bsNama;
        modal.querySelector('#pimpinanTanggalUpload').textContent = "Tanggal Upload: " + button.dataset.bsTanggal_upload;
    });

    modal.addEventListener('hidden.bs.modal', function () {
        modal.querySelector('#pimpinanModalLabel').textContent = '';
        modal.querySelector('#pimpinanJabatan').textContent = '';
        modal.querySelector('#pimpinanMotivasi').textContent = '';
        modal.querySelector('#pimpinanImage').src = '';
        modal.querySelector('#pimpinanImage').alt = '';
        modal.querySelector('#pimpinanTanggalUpload').textContent = '';
    });
});
</script>
@endpush
