@extends('layouts.layout')

@section('title', 'Struktur Organisasi')

@include('partials.accessibility')

@section('content')
    <div class="struktur-organisasi text-center mt-2 mb-3">
        @foreach($data as $item)
            <!-- Card Container with Header -->
            <div class="card mx-auto mb-4" style="max-width: 90%; border-radius: 15px; box-shadow: 0 4px 20px rgba(0, 51, 102, 0.2);">
                
                <!-- Card Header with Judul dari Database -->
                <div class="card-header text-center" style="background-color: #2b5076; color: white; font-size: 2rem; font-weight: bold; border-radius: 15px 15px 0 0;">
                    {{ $item->judul }}
                </div>

                <!-- Card Body -->
                <div class="card-body">
                    <!-- Foto -->
                    @if($item->foto)
                        <div class="mb-4 text-center">
                            <img src="{{ asset('storage/' . $item->foto) }}"
                                 alt="Struktur Organisasi"
                                 class="img-fluid rounded"
                                 style="display: block; margin: 0 auto; max-width: 100%; border: 3px solid #003366; box-shadow: 0 4px 15px rgba(0, 51, 102, 0.3);">
                        </div>
                    @else
                        <p class="text-muted">Tidak ada foto</p>
                    @endif

                    <!-- Deskripsi -->
                    <p class="card-text text-justify" style="color: #000000; font-size: 1.1rem; line-height: 1.6;">
                        {{ $item->deskripsi }}
                    </p>
                </div>
            </div>
        @endforeach
    </div>
@endsection
