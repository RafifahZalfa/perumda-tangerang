@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        <h1>{{ $berita->title }}</h1>
        <p>{{ $berita->content }}</p>
        @if($berita->image)
            <img src="{{ asset($berita->image) }}" alt="Gambar Berita" class="img-fluid mb-3" style="max-width: 600px;">
        @endif
        <a href="{{ route('admin.berita.edit', $berita->id) }}" class="btn btn-warning">Edit</a>
        <form action="{{ route('admin.berita.destroy', $berita->id) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Hapus</button>
        </form>
    </div>
@endsection
