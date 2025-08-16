<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Transaction;
use App\Models\Shipment;
use Carbon\Carbon;

class CancelExpiredTransactions extends Command
{
    /**
     * Nama perintah artisan yang bisa dijalankan.
     */
    protected $signature = 'transactions:cancel-expired';

    /**
     * Deskripsi perintah ini.
     */
    protected $description = 'Batalkan transaksi jika belum bayar dan sudah melewati batas waktu pembayaran';

    /**
     * Fungsi utama saat perintah dijalankan.
     */
    public function handle()
    {
        \Log::info('[transactions:cancel-expired] Command dijalankan pada ' . now());

        // Ambil transaksi yang belum bayar dan sudah expired
        $transactions = Transaction::with('shipment')
            ->where('status_pembayaran', 'pending')
            ->whereNull('payment_proof')
            ->where('expires_at', '<', Carbon::now())
            ->get();

        $jumlah = $transactions->count();

        foreach ($transactions as $trx) {
            // Update status pembayaran
            $trx->status_pembayaran = 'gagal';
            $trx->save();

            // Cek apakah shipment valid sebelum update
            if ($trx->shipment instanceof Shipment) {
                $trx->shipment->status = 'dibatalkan';
                $trx->shipment->save();

                \Log::info("Transaksi ID {$trx->id}: shipment dibatalkan.");
            } else {
                \Log::warning("Transaksi ID {$trx->id} tidak punya shipment atau shipment tidak valid.");
            }
        }

        \Log::info("[transactions:cancel-expired] Jumlah transaksi expired yang dibatalkan: $jumlah");

        $this->info("Total transaksi expired yang dibatalkan: $jumlah");
    }
}
