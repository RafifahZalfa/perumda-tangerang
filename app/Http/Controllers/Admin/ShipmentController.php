<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Shipment;
use Carbon\Carbon;

class ShipmentController extends Controller
{
    /**
     * Tampilkan daftar transaksi dengan pengiriman.
     */
public function index(Request $request)
{
    $query = Transaction::with(['shipment', 'details.product'])
        ->whereHas('shipment')
        ->where(function ($q) {
            $q->where('payment_method', 'cod')
              ->orWhereNotNull('payment_proof')
              ->orWhereHas('shipment', function ($s) {
                  $s->where('status', 'dibatalkan');
              });
        });

    // Filter tanggal
    if ($request->filled('date')) {
        $query->whereDate('created_at', $request->date);
    }

    // Filter status pengiriman
    if ($request->filled('status')) {
        $query->whereHas('shipment', function ($s) use ($request) {
            $s->where('status', $request->status);
        });
    }

    $transactions = $query->orderBy('created_at', 'desc')->paginate(10);

  $newShipmentsCount = \App\Models\Shipment::where('updated_at', '>=', Carbon::now()->subMinutes(10))->count();

 $unprocessedShipments = \App\Models\Shipment::whereIn('status', ['dikirim', 'dikemas', 'belum dikirim'])->count();
 
    return view('admin.shipments.index', compact('transactions', 'newShipmentsCount', 'unprocessedShipments'));
}

    public function edit($id)
    {
        $transaction = Transaction::with('shipment')->findOrFail($id);
        $statuses = ['belum bayar', 'dikemas', 'dikirim', 'selesai', 'dibatalkan'];

        return view('admin.shipments.edit', compact('transaction', 'statuses'));
    }

    /**
     * Simpan status pengiriman dan pembayaran.
     */
public function update(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:belum bayar,dikemas,dikirim,selesai,dibatalkan',
        'note' => 'nullable|string|max:255',
        'status_pembayaran' => 'required|in:pending,lunas',
        'resi' => 'nullable|string|max:100',
    ]);

    $transaction = Transaction::with('shipment')->findOrFail($id);
    $shipment = Shipment::firstOrNew(['transaction_id' => $transaction->id]);

    if ($shipment->exists && $shipment->status === 'dibatalkan') {
        return redirect()->route('admin.shipments.index')->with('error', 'Status sudah dibatalkan dan tidak dapat diubah.');
    }

    if ($request->status_pembayaran === 'lunas' && $request->status === 'dikemas') {
        $shipment->status = 'sudah dikirim';
    } else {
        $shipment->status = $request->status;
    }

    $shipment->note = $request->note ?? '';
    $shipment->resi = $request->resi ?? null;
    $shipment->save();

    $transaction->status_pembayaran = $request->status_pembayaran;
    $transaction->save();

    return redirect()->route('admin.shipments.index')->with('success', 'Status berhasil diperbarui.');
}


    /**
     * Bulk delete shipment.
     */
    public function bulkDelete(Request $request)
    {
        $ids = $request->input('shipment_ids');

        if (!$ids || !is_array($ids)) {
            return redirect()->back()->with('error', 'Tidak ada pengiriman yang dipilih.');
        }

        $deleted = Shipment::whereIn('id', $ids)->delete();

        return redirect()->back()->with(
            $deleted ? 'success' : 'error',
            $deleted ? 'Pengiriman berhasil dihapus.' : 'Gagal menghapus pengiriman.'
        );
    }

    /**
     * Ajax update status pembayaran.
     */
    public function updatePaymentStatus(Request $request, $id)
    {
        $request->validate([
            'status_pembayaran' => 'required|in:pending,lunas',
        ]);

        $transaction = Transaction::findOrFail($id);
        $transaction->status_pembayaran = $request->status_pembayaran;
        $transaction->save();

        return response()->json(['success' => true]);
    }

    /**
     * Verifikasi manual pembayaran.
     */
    public function verifyPayment($id)
    {
        $transaction = Transaction::findOrFail($id);

        if ($transaction->status_pembayaran !== 'waiting_verification') {
            return redirect()->back()->with('error', 'Bukti pembayaran sudah diverifikasi atau tidak valid.');
        }

        $transaction->status_pembayaran = 'lunas';
        $transaction->status = 'dikemas';
        $transaction->save();

        return redirect()->back()->with('success', 'Bukti pembayaran berhasil diverifikasi.');
    }
    
public function checkNew(Request $request)
{
    $since = $request->input('since') / 1000; // dari JS timestamp (milidetik)

    $updatedShipments = \App\Models\Shipment::where('updated_at', '>', date('Y-m-d H:i:s', $since))
                        ->with('transaction')
                        ->get();

    return response()->json([
        'updatedShipments' => $updatedShipments
    ]);
}



}
