@extends('layouts.layout')

@section('title', 'Data Pejabat')

@include('partials.accessibility')

@section('content')
<style>
    .pejabat-container {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        justify-content: center;
        padding: 0 12px;
    }

    .pejabat-card {
        flex: 1 1 calc(25% - 16px); /* 4 kolom */
        max-width: calc(25% - 16px);
        background: #fff;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        display: flex;
        flex-direction: column;
        text-decoration: none;
        color: inherit;
    }

    .pejabat-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
    }

    .pejabat-card img {
        width: 100%;
        height: 250px;
        object-fit: cover;
    }

    .pejabat-body {
        padding: 16px;
        text-align: center;
    }

    .pejabat-body h5 {
        font-weight: 600;
        font-size: 1.1rem;
        margin-bottom: 4px;
    }

    .pejabat-body p {
        color: #555;
        font-size: 0.95rem;
        margin: 0;
    }

    @media (max-width: 992px) {
        .pejabat-card {
            flex: 1 1 calc(50% - 16px);
            max-width: calc(50% - 16px);
        }
    }

    @media (max-width: 576px) {
        .pejabat-card {
            flex: 1 1 100%;
            max-width: 100%;
        }
    }

    /* Perbaikan heading */
    .judul-pejabat {
        margin-top: 0 !important;
        padding-top: 10px;
        margin-bottom: 20px;
        text-align: center;
        font-weight: bold;
        font-size: 1.75rem;
        color: #000;
    }

    .section-wrapper {
        padding-top: 20px;
        padding-bottom: 30px;
    }
</style>

<div class="container section-wrapper">
    <h2 class="judul-pejabat">Nama Pejabat</h2>

    <div class="pejabat-container">
        @foreach($jabatans as $j)
            <a href="#" class="pejabat-card" data-bs-toggle="modal" data-bs-target="#pejabatModal"
               data-bs-image="{{ $j->foto ? asset('storage/' . $j->foto) : asset('images/default-profile.jpg') }}"
               data-bs-nama="{{ $j->nama }}"
               data-bs-jabatan="{{ $j->jabatan }}"
               data-bs-tanggal_masuk="{{ $j->tanggal_masuk }}"
               data-bs-motivasi="{{ $j->motivasi }}">
                <img src="{{ $j->foto ? asset('storage/' . $j->foto) : asset('images/default-profile.jpg') }}"
                     alt="{{ $j->nama }}">
                <div class="pejabat-body">
                    <h5>{{ $j->nama }}</h5>
                    <p>{{ $j->jabatan }}</p>
                </div>
            </a>
        @endforeach
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="pejabatModal" tabindex="-1" aria-labelledby="pejabatModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-center fw-bold" id="pejabatModalLabel"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <img src="" id="pejabatImage" class="img-fluid rounded mb-3" alt="">
                    </div>
                    <div class="col-md-6 d-flex flex-column justify-content-center">
                        <div class="mb-3">
                            <h6 class="fw-bold text-primary mb-1">
                                <i class="fa-solid fa-user-tie me-2 text-info"></i> Jabatan
                            </h6>
                            <p id="pejabatJabatan" class="text-secondary fs-6 mb-0">-</p>
                        </div>

                        <div class="mb-3">
                            <h6 class="fw-bold text-success mb-1">
                                <i class="fa-solid fa-calendar-check me-2 text-success"></i> Tanggal Masuk
                            </h6>
                            <p id="pejabatTanggalMasuk" class="text-secondary fs-6 mb-0">-</p>
                        </div>

                        <div class="mb-3">
                            <h6 class="fw-bold text-warning mb-1">
                                <i class="fa-solid fa-lightbulb me-2 text-warning"></i> Motivasi
                            </h6>
                            <blockquote class="blockquote mb-0">
                                <p id="pejabatMotivasi" class="fst-italic text-muted">-</p>
                            </blockquote>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script Modal -->
<script>
    document.getElementById('pejabatModal').addEventListener('show.bs.modal', function (event) {
        var link = event.relatedTarget;
        this.querySelector('#pejabatImage').src = link.dataset.bsImage;
        this.querySelector('#pejabatModalLabel').textContent = link.dataset.bsNama;
        this.querySelector('#pejabatJabatan').textContent = link.dataset.bsJabatan;
        this.querySelector('#pejabatTanggalMasuk').textContent = link.dataset.bsTanggal_masuk;
        this.querySelector('#pejabatMotivasi').textContent = '"' + link.dataset.bsMotivasi + '"';
    });
</script>
@endsection
