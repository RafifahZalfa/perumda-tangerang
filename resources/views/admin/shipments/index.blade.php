@extends('layouts.app')

@section('title', 'Status Pengiriman')

@section('content')
<div class="container mt-4" style="max-width: 1000px;">

    <h4 class="mb-3">Status Pengiriman</h4>

    @if(session('success'))
        <div class="alert alert-success small p-2">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger small p-2">{{ session('error') }}</div>
    @endif

    <form method="GET" action="{{ route('admin.shipments.index') }}" class="mb-3 d-flex gap-2 flex-wrap align-items-end small">
        <div class="flex-grow-1" style="min-width:200px;">
            <label for="date" class="form-label mb-1">Tanggal</label>
            <input type="date" name="date" id="date" class="form-control form-control-sm" value="{{ request('date') }}">
        </div>
        <button type="submit" class="btn btn-primary btn-sm px-3">Filter</button>
        <a href="{{ route('admin.shipments.index') }}" class="btn btn-secondary btn-sm px-3">Reset</a>
    </form>

    <form id="bulk-delete-form" action="{{ route('admin.shipments.bulkDelete') }}" method="POST">
        @csrf

        @if($transactions->count())
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2 small">
            <div class="text-muted">
                <span class="badge bg-success">Selesai</span> = pengiriman selesai |
                <span class="badge bg-warning text-dark">Proses</span> = masih proses |
                <span class="badge bg-danger">Dibatalkan</span> = pesanan dibatalkan
            </div>
            <button id="deleteSelected" class="btn btn-danger btn-sm px-3" disabled>
                <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                <i class="fas fa-trash-alt me-1"></i> Hapus Terpilih
            </button>
        </div>
        @endif

        <div class="table-responsive">
            <table class="table table-sm table-bordered align-middle text-nowrap" style="font-size: 0.8rem;">
                <thead class="table-light text-center">
                    <tr>
                        <th><input type="checkbox" id="selectAll"></th>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Tgl Checkout</th>
                        <th>Alamat</th>
                        <th>Telepon</th>
                        <th>Bayar</th>
                        <th>Status</th>
                        <th>Bukti</th>
                        <th>Produk</th>
                        <th>Pengiriman</th>
                        <th>Catatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $transaction)
                        @php
                            $status = strtolower($transaction->shipment->status ?? '');
                            $isSelesai = in_array($status, ['selesai', 'sudah dikirim']);
                            $isDibatalkan = $status === 'dibatalkan';
                            $items = json_decode($transaction->cart_data, true) ?? [];
                            $subtotal = $transaction->total_price ?? 0;
                            $ongkir = $transaction->ongkir ?? 0;
                            $grandTotal = $subtotal + $ongkir;
                        @endphp
                        <tr class="{{ $isDibatalkan ? 'table-danger' : ($isSelesai ? 'table-success' : 'table-warning') }}">
                            <td class="text-center">
                                @if($transaction->shipment)
                                    <input type="checkbox" class="item-checkbox" name="shipment_ids[]" value="{{ $transaction->shipment->id }}">
                                @endif
                            </td>
                            <td>{{ $transaction->transaction_code ?? 'PPT' . str_pad($transaction->id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td>{{ $transaction->name }}</td>
                            <td>{{ $transaction->created_at->format('d-m-Y') }}</td>
                            <td style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $transaction->address }}">
                                {{ $transaction->address ?? '-' }}
                                <button type="button" class="btn btn-sm btn-light border ms-1" onclick="navigator.clipboard.writeText('{{ $transaction->address }}')" title="Copy alamat">
                                    <i class="fas fa-copy"></i>
                                </button>
                            </td>
                          <td>
   @php
    $raw = preg_replace('/[^0-9]/', '', $transaction->phone);
    if (str_starts_with($raw, '0')) $no = '62' . substr($raw, 1);
    elseif (str_starts_with($raw, '62')) $no = $raw;
    elseif (str_starts_with($raw, '8')) $no = '62' . $raw;
    else $no = '62' . $raw;

    $statusText = ucfirst(strtolower($transaction->shipment->status ?? 'Belum Dikirim'));
    $nama = $transaction->name ?? 'Pelanggan';
    $kode = $transaction->transaction_code ?? 'PPT' . str_pad($transaction->id, 5, '0', STR_PAD_LEFT);
    $alamat = $transaction->address ?? '-';
    $resi = $transaction->shipment->resi ?? '-';

    $items = json_decode($transaction->cart_data, true) ?? [];
    $subtotal = $transaction->total_price ?? 0;
    $ongkir = $transaction->ongkir ?? 0;
    $grandTotal = $subtotal + $ongkir;

    $pesan = "Halo *$nama* 👋\n\n";
    $pesan .= "Terima kasih telah berbelanja di *Perumda Pasar Kota Tangerang* 🛒\n\n";
    $pesan .= "📦 *Detail Pesanan:*\n";
    $pesan .= "Kode Transaksi: *$kode*\n";
    $pesan .= "Status Pengiriman: *$statusText*\n";
    if ($resi && $resi !== '-') {
        $pesan .= "Nomor Resi: *$resi*\n";
    }
    $pesan .= "\n📍 *Alamat Pengiriman:*\n$alamat\n\n";

    $pesan .= "🛍️ *Daftar Produk:*\n";
    foreach ($items as $item) {
        $pesan .= "- " . ($item['name'] ?? '-') . " (x" . ($item['quantity'] ?? 0) . ")\n";
    }

    $pesan .= "\n💰 *Total Pembayaran:*\n";
    $pesan .= "Rp " . number_format($grandTotal, 0, ',', '.') . "\n\n";

    $pesan .= "Jika ada pertanyaan, silakan hubungi kami melalui WhatsApp ini. Terima kasih 🙏";
@endphp
    <div>{{ $transaction->phone }}</div>
    <a href="https://wa.me/{{ $no }}?text={{ urlencode($pesan) }}" target="_blank" class="btn btn-sm btn-success mt-1">
        <i class="fab fa-whatsapp"></i>
    </a>
</td>
                            <td class="text-center">
                                @switch($transaction->payment_method)
                                    @case('qris')<span class="badge bg-info text-dark">QRIS</span>@break
                                    @case('cod')<span class="badge bg-secondary">COD</span>@break
                                    @case('transfer')<span class="badge bg-dark">Transfer</span>@break
                                    @default<span class="text-muted">-</span>
                                @endswitch
                            </td>
                            <td class="text-center">
                                @if($transaction->status_pembayaran === 'pending')
                                    <span class="badge bg-warning text-dark">Belum Bayar</span>
                                @elseif($transaction->status_pembayaran === 'lunas')
                                    <span class="badge bg-success">Sudah Bayar</span>
                                @elseif($transaction->status_pembayaran === 'waiting_verification')
                                    <span class="badge bg-info text-dark">Verifikasi</span>
                                @else
                                    <span class="badge bg-secondary">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($transaction->payment_proof)
                                    <a href="{{ asset('storage/' . $transaction->payment_proof) }}" target="_blank">
                                        <img src="{{ asset('storage/' . $transaction->payment_proof) }}" alt="Bukti" style="max-width:60px;" class="img-thumbnail">
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <ul class="mb-1 ps-3">
                                    @foreach ($items as $item)
                                        <li>{{ $item['name'] ?? '-' }} (x{{ $item['quantity'] ?? 0 }})</li>
                                    @endforeach
                                </ul>
                                <small class="d-block text-muted">Rp {{ number_format($grandTotal,0,',','.') }}</small>
                            </td>
                            <td class="text-center">
                                @if($transaction->shipment)
                                    <span class="badge {{ $isDibatalkan ? 'bg-danger' : ($isSelesai ? 'bg-success' : 'bg-warning text-dark') }}">
                                        {{ ucfirst($transaction->shipment->status) }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary">Belum Dikirim</span>
                                @endif
                            </td>
                            <td>
                                @if($transaction->shipment)
                                    @php
                                        $reason = $transaction->shipment->cancel_reason ?? $transaction->shipment->note ?? '-';
                                    @endphp
                                    @if($isDibatalkan)
                                        <span class="text-danger fw-semibold small">Batal: {{ $reason }}</span>
                                    @else
                                        <small>{{ $transaction->shipment->note ?? '-' }}</small>
                                    @endif
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.shipments.edit', $transaction->id) }}" class="btn btn-sm btn-primary">Ubah</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="text-center text-muted small">Tidak ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </form>

    <div class="mt-3 small">
        {{ $transactions->links() }}
    </div>

</div>

<audio id="shipmentNotifSound" src="{{ asset('notif.mp3') }}" preload="auto"></audio>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const selectAll = document.getElementById('selectAll');
        const checkboxes = document.querySelectorAll('.item-checkbox');
        const deleteBtn = document.getElementById('deleteSelected');

        function toggleDeleteBtn() {
            deleteBtn.disabled = [...checkboxes].every(cb => !cb.checked);
        }

        if (selectAll) {
            selectAll.addEventListener('change', () => {
                checkboxes.forEach(cb => cb.checked = selectAll.checked);
                toggleDeleteBtn();
            });
        }

        checkboxes.forEach(cb => cb.addEventListener('change', toggleDeleteBtn));

        deleteBtn.addEventListener('click', (e) => {
            if (!confirm('Yakin ingin menghapus pengiriman terpilih?')) {
                e.preventDefault();
            } else {
                deleteBtn.querySelector('.spinner-border').classList.remove('d-none');
            }
        });

        toggleDeleteBtn();

        // Notifikasi suara polling
        let lastCheck = Date.now();
        const sound = document.getElementById('shipmentNotifSound');

        document.addEventListener('click', () => {
            sound.play().catch(() => {});
        }, { once: true });

        setInterval(() => {
            fetch("{{ route('admin.shipments.checkNew') }}?since=" + lastCheck)
                .then(res => res.json())
                .then(data => {
                    if (data.updatedShipments && data.updatedShipments.length > 0) {
                        sound.currentTime = 0;
                        sound.play().catch(e => console.log("Gagal play suara:", e));
                        alert("Ada update status pengiriman!");
                    }
                    lastCheck = Date.now();
                })
                .catch(err => console.error("Polling error:", err));
        }, 10000);
    });
</script>

<style>
.table-sm td, .table-sm th {
    padding: 4px 8px !important;
}
.badge {
    font-size: 0.65rem !important;
}
.btn-sm {
    font-size: 0.75rem !important;
    padding: 3px 8px !important;
}
.small {
    font-size: 0.75rem !important;
}
</style>
@endsection
