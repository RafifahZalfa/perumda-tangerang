<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->string('payment_proof')->nullable(); // untuk menyimpan nama file bukti

            // ubah default payment_status jadi 'pending'
            $table->string('payment_status')->default('pending')->change(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            // hapus kolom payment_proof
            $table->dropColumn('payment_proof');

            // kembalikan default ke sebelumnya, misalnya 'belum bayar'
            $table->string('payment_status')->default('belum bayar')->change();
        });
    }
};
