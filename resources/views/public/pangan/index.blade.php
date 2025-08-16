@extends('layouts.layout')

@include('partials.accessibility')

@section('content')
    <h1>Info Pangan</h1>
    
    <div class="categories">
        @foreach ($kategoris as $kategori)
            <div class="category">
                <h2>{{ $kategori->nama_kategori }}</h2>
                <ul>
                    @foreach ($kategori->hargaAkomodasis as $akomodasi)
                        <li>{{ $akomodasi->nama_akomodasi }} - Rp {{ number_format($akomodasi->harga) }}</li>
                    @endforeach
                </ul>
                <a href="{{ route('public.pangan.detail', ['slug' => $kategori->slug]) }}" class="btn btn-primary">
                    Lihat Detail {{ $kategori->nama_kategori }}
                </a>

                </a>
            </div>
        @endforeach
    </div>
@endsection
