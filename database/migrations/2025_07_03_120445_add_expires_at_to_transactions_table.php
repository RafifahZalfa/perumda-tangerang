<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->enum('status_pembayaran', ['pending', 'lunas', 'gagal'])->default('pending');
            $table->enum('status_transaksi', ['menunggu', 'diproses', 'selesai', 'batal'])->default('menunggu');
            $table->dateTime('expires_at')->nullable()->after('status_transaksi');

        });
    }

    public function down(): void
{
    Schema::table('transactions', function (Blueprint $table) {
        $table->dropColumn(['status_pembayaran', 'status_transaksi', 'expires_at']); // ✅ Bukan expired_at
    });
}

};
