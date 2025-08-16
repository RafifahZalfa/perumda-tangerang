@extends('layouts.layout')

@include('partials.accessibility')

@section('content')
<div class="container py-4 pt-5 pt-md-4 mt-8">
    <h2 class="text-center mb-4 text-2xl font-bold text-blue-800">Peraturan Perumda</h2>

    <div class="row justify-content-center g-4">
        @foreach($peraturans as $item)
        <div class="col-12 col-sm-6 col-md-4 col-lg-3 px-2 d-flex justify-content-center">
            <div class="card h-100 shadow-sm border-0 rounded-4 text-center"
                 style="background: linear-gradient(to bottom right, #e6f0ff, #ffffff); transition: 0.3s;"
                 onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 10px 20px rgba(0,0,0,0.1)'"
                 onmouseout="this.style.transform='none'; this.style.boxShadow='0 4px 8px rgba(0,0,0,0.05)'">

                <div class="card-body px-3 py-4 d-flex flex-column justify-content-between h-100">
                    <div>
                        <h5 class="card-title fw-bold mb-3 text-dark">{{ $item->judul }}</h5>
                        <p class="text-muted mb-4">
                            <i class="bi bi-calendar-event me-1"></i>{{ \Carbon\Carbon::parse($item->tanggal)->format('d F Y') }}
                        </p>
                    </div>
                    <div class="mt-auto">
                        <a href="{{ asset('storage/' . $item->pdf_path) }}" target="_blank" class="btn btn-outline-primary btn-sm w-100">
                            📄 Buka PDF
                        </a>
                    </div>
                </div>

            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
