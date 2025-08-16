@extends('layouts.app')
@section('title', 'Edit Pengiriman')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4 fw-bold">Edit Pengiriman</h3>

    <form action="{{ route('admin.shipments.update', $transaction->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Status Pengiriman --}}
        <div class="mb-3">
            <label for="status" class="form-label fw-semibold">Status Pengiriman</label>
            <select name="status" id="status" class="form-select" required>
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" {{ $transaction->shipment && $transaction->shipment->status === $status ? 'selected' : '' }}>
                        {{ ucfirst($status) }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Status Pembayaran --}}
        <div class="mb-3">
            <label for="status_pembayaran" class="form-label fw-semibold">Status Pembayaran</label>
            <select name="status_pembayaran" id="status_pembayaran" class="form-select" required>
                <option value="pending" {{ $transaction->status_pembayaran === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="lunas" {{ $transaction->status_pembayaran === 'lunas' ? 'selected' : '' }}>Lunas</option>
            </select>
        </div>

        {{-- Catatan --}}
        <div class="mb-3">
            <label for="note" class="form-label fw-semibold">Catatan (opsional)</label>
            <textarea name="note" id="note" class="form-control" rows="3" placeholder="Catatan pengiriman">{{ $transaction->shipment?->note }}</textarea>
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('admin.shipments.index') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
