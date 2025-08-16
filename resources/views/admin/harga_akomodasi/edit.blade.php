@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Harga Komoditas</h2>

    <form action="{{ route('admin.harga_akomodasi.update', $hargaAkomodasi->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nama_akomodasi">Nama Komoditas</label>
            <input type="text" name="nama_akomodasi" class="form-control" value="{{ $hargaAkomodasi->nama_akomodasi }}" required>
        </div>

        <div class="mb-3">
            <label for="harga">Harga</label>
            <input type="number" name="harga" class="form-control" value="{{ $hargaAkomodasi->harga }}" required>
        </div>
        
        <div class="mb-3">
            <label for="satuan_id">Satuan</label>
            <select name="satuan_id" class="form-control" required>
                <option value="">Pilih Satuan</option>
                @foreach($satuans as $satuan)
                    <option value="{{ $satuan->id }}" {{ $hargaAkomodasi->satuan_id == $satuan->id ? 'selected' : '' }}>
                        {{ $satuan->nama_satuan }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="kategori_id">Kategori</label>
            <select name="kategori_id" class="form-control" required>
                <option value="">Pilih Kategori</option>
                @foreach($kategoris as $kategori)
                    <option value="{{ $kategori->id }}" {{ $hargaAkomodasi->kategori_id == $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="pasar_id">Pasar</label>
            <select name="pasar_id" class="form-control" required>
                <option value="">Pilih Pasar</option>
                @foreach($pasars as $p)
                    <option value="{{ $p->id }}" {{ $hargaAkomodasi->pasar_id == $p->id ? 'selected' : '' }}>
                        {{ $p->nama_pasar }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group mb-3">
            <label for="akomodasi_date">Tanggal</label>
            <input type="datetime-local" name="akomodasi_date" id="akomodasi_date" class="form-control"
                value="{{ old('akomodasi_date', $hargaAkomodasi->akomodasi_date ? \Carbon\Carbon::parse($hargaAkomodasi->akomodasi_date)->format('Y-m-d\TH:i') : '') }}">
        </div>

        <style>
.save-button {
  background-color: #4a83c4; /* versi terang dari #3a6ea5 */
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
  background-color: #3a6ea5; /* balik ke yang lebih gelap saat hover */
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

<button class="save-button">
  <svg viewBox="0 0 24 24" fill="currentColor">
    <path d="M17 3H5a2 2 0 0 0-2 2v14l4-4h10a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2zM7 9h6v2H7V9zm0 4h4v2H7v-2z"/>
  </svg>
  Simpan
</button>
    </form>
</div>
@endsection
