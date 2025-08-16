@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Tambah Harga Komoditas</h2>

    <form action="{{ route('admin.harga_akomodasi.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="nama_akomodasi" class="form-label">Nama Komoditas</label>
            <input type="text" name="nama_akomodasi" id="nama_akomodasi" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="harga" class="form-label">Harga</label>
            <input type="number" name="harga" id="harga" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="satuan_id" class="form-label">Satuan</label>
            <select name="satuan_id" id="satuan_id" class="form-control" required>
                <option value="">Pilih Satuan</option>
                @foreach($satuans as $satuan)
                    <option value="{{ $satuan->id }}">{{ $satuan->nama_satuan }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="kategori_id" class="form-label">Kategori</label>
            <select name="kategori_id" id="kategori_id" class="form-control" required>
                <option value="">Pilih Kategori</option>
                @foreach($kategoris as $kategori)
                    <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="pasar_id" class="form-label">Pasar</label>
            <select name="pasar_id" id="pasar_id" class="form-control" required>
                <option value="">Pilih Pasar</option>
                @foreach($pasars as $p)
                    <option value="{{ $p->id }}">{{ $p->nama_pasar }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="akomodasi_date" class="form-label">Tanggal</label>
            <input type="datetime-local" name="akomodasi_date" id="akomodasi_date" class="form-control"
                value="{{ old('akomodasi_date', isset($hargaAkomodasi) ? $hargaAkomodasi->akomodasi_date->format('Y-m-d\TH:i') : '') }}">
        </div>

        <button class="save-button mt-4" type="submit">
            <svg viewBox="0 0 24 24" fill="currentColor">
                <path d="M17 3H5a2 2 0 0 0-2 2v14l4-4h10a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2zM7 9h6v2H7V9zm0 4h4v2H7v-2z"/>
            </svg>
            Simpan
        </button>
    </form>
</div>

<style>
.save-button {
  background-color: #4a83c4;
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
  background-color: #3a6ea5;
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
@endsection
