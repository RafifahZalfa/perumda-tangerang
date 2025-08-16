@extends('layouts.layout')

@include('partials.accessibility')

@section('content')
    <h1>Tambah Harga Akomodasi</h1>

    <form action="{{ route('harga_akomodasi.store') }}" method="POST">
        @csrf
        <label for="nama">Nama Akomodasi</label>
        <input type="text" id="nama" name="nama" required>

        <label for="harga">Harga</label>
        <input type="number" id="harga" name="harga" required>

        <button type="submit">Simpan</button>
    </form>
@endsection
