@extends('layouts.app')

@section('title', 'Atur Ongkos Kirim')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

                <div class="mt-5 pt-3">
                    <h4 class="text-center mb-4 fw-bold text-uppercase" style="font-family: 'Times New Roman', serif;">
                         Penyesuaian Tarif Ongkos Kirim Pasar Kota Tangerang
                    </h4>

                    @if(session('success'))
                        <div class="alert alert-success border-success text-center">
                            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('admin.ongkir.update') }}" method="POST" class="needs-validation" novalidate>
                        @csrf

                        <div class="mb-4">
                            <label for="harga" class="form-label fw-semibold">Nominal Ongkos Kirim (dalam Rupiah)</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light fw-bold">Rp</span>
                                <input type="number"
                                       class="form-control @error('harga') is-invalid @enderror"
                                       id="harga"
                                       name="harga"
                                       placeholder="Contoh: 10000"
                                       value="{{ old('harga', $ongkir->harga ?? 0) }}"
                                       required min="0">
                            </div>
                            @error('harga')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-lg btn-outline-primary fw-semibold px-4">
                                <i class="bi bi-save me-2"></i> Simpan Perubahan Tarif
                            </button>
                        </div>
                    </form>

                    <hr class="my-4">

                    <div class="small text-muted text-center">
                        Terakhir diperbarui: 
                        <strong>{{ $ongkir->updated_at ? $ongkir->updated_at->format('d M Y H:i') : '-' }}</strong>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    body {
        background: #f8f9fa;
    }
    .form-label {
        font-family: Georgia, serif;
        font-size: 1.05rem;
    }
</style>
@endsection
