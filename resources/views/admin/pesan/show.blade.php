@extends('layouts.app')

@section('title', 'Detail Pesan')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="mb-4">
                <h3 class="fw-bold text-primary">
                    <i class="fas fa-envelope-open-text me-2"></i>Detail Pesan
                </h3>
                <hr>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-muted">Nama Pengirim</label>
                        <div class="fs-5">{{ $pesan->name }}</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-muted">Email</label>
                        <div class="fs-6 text-primary">{{ $pesan->email }}</div>
                    </div>

                    @if(!empty($pesan->subject))
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-muted">Subjek</label>
                        <div class="fs-6">{{ $pesan->subject }}</div>
                    </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-muted">Isi Pesan</label>
                        <div class="border rounded p-3 bg-light">
                            {!! nl2br(e($pesan->message)) !!}
                        </div>
                    </div>

                    <div class="text-end">
                        <a href="{{ route('admin.pesan.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar Pesan
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
