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
        Schema::table('transaction_details', function (Blueprint $table) {
            // Hapus foreign key constraint terlebih dahulu
            $table->dropForeign(['product_id']);

            // Lalu hapus kolom product_id
            $table->dropColumn('product_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transaction_details', function (Blueprint $table) {
            // Tambahkan kembali kolom product_id jika rollback
            $table->unsignedBigInteger('product_id')->nullable();

            // Dan tambahkan kembali foreign key-nya
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
        });
    }
};
