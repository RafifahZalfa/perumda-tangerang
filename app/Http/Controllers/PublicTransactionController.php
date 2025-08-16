<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Shipment;
use Carbon\Carbon;

class PublicTransactionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Halaman daftar pengiriman user
    public function indexPengiriman()
    {
        $transactions = Transaction::with([
            'shipment',
            'details.product'
        ])
        ->where('user_id', auth()->id())
        ->orderBy('created_at', 'desc')
        ->get();

        return view('public.pengiriman.index', compact('transactions'));
    }

    // Menampilkan detail pengiriman
    public function showPengiriman($id)
    {
        $transaction = Transaction::with(['shipment', 'details.product'])
            ->where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return view('public.pengiriman.show', compact('transaction'));
    }

    // Admin update status pengiriman
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:belum bayar,dikemas,dikirim,selesai,dibatalkan,expires',
            'note' => 'nullable|string|max:255',
            'cancel_reason' => 'nullable|string|max:255',
        ]);

        $transaction = Transaction::findOrFail($id);
        $shipment = $transaction->shipment;

        if ($shipment && $shipment->status === 'dibatalkan') {
            return redirect()->route('admin.shipments.index')
                ->with('error', 'Status pengiriman sudah dibatalkan oleh pembeli dan tidak dapat diubah.');
        }

        if (!$shipment) {
            $shipment = new Shipment();
            $shipment->transaction_id = $transaction->id;
        }

        $shipment->status = $request->status;
        $shipment->note = $request->note;
        $shipment->cancel_reason = $request->status === 'dibatalkan' ? $request->cancel_reason : null;
        $shipment->save();

        return redirect()->route('admin.shipments.index')
            ->with('success', 'Status pengiriman berhasil diupdate.');
    }

    public function cancelOrder(Request $request, $id)
    {
        $transaction = Transaction::with('shipment')
            ->where('id', $id)
            ->where('user_id', auth()->id())
            ->where(function ($query) {
                $query->where('status_pembayaran', 'pending')
                      ->orWhere('status_transaksi', 'menunggu');
            })
            ->first();

        if (!$transaction) {
            return redirect()->back()->with('error', 'Transaksi tidak ditemukan atau tidak dapat dibatalkan.');
        }

        $transaction->cancel_reason = $request->input('cancel_reason') ?? 'Dibatalkan oleh pengguna';
        $transaction->status_pembayaran = 'gagal';
        $transaction->status_transaksi = 'batal';
        $transaction->save();

        // Simpan juga status shipment jika ada
        if ($transaction->shipment) {
            $transaction->shipment->status = 'dibatalkan';
            $transaction->shipment->cancel_reason = $transaction->cancel_reason;
            $transaction->shipment->save();
        }

        return redirect()->route('public.transaksi.belum-bayar')
            ->with('success', 'Pesanan berhasil dibatalkan.');
    }

    // Callback otomatis dari sistem pembayaran (contoh manual)
    public function handlePaymentCallback(Request $request)
    {
        $transaction = Transaction::where('payment_code', $request->payment_code)->firstOrFail();

        $transaction->status_pembayaran = 'lunas';
        $transaction->save();

        $shipment = $transaction->shipment;

        if (!$shipment) {
            $shipment = new Shipment();
            $shipment->transaction_id = $transaction->id;
        }

        if ($shipment->status !== 'dibatalkan') {
            $shipment->status = 'dikemas';
            $shipment->save();
        }

        return response()->json(['message' => 'Pembayaran berhasil dan status diperbarui']);
    }

    public function belumBayar()
    {
        $transactions = \App\Models\Transaction::with('details.product')
            ->where('user_id', auth()->id())
            ->where('status_transaksi', 'menunggu')
            ->where('status_pembayaran', 'pending') // ⬅ hanya yang belum upload bukti
            ->orderBy('created_at', 'desc')
            ->get();
    
        return view('public.transaksi.belum-bayar', compact('transactions'));
    }
    
}
