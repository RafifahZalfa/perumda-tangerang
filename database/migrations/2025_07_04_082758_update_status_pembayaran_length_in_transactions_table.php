<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateStatusPembayaranLengthInTransactionsTable extends Migration
{
    public function up()
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->string('status_pembayaran', 50)->default('pending')->change();
        });
    }

    public function down()
    {
        Schema::table('transactions', function (Blueprint $table) {
            // Ubah kembali ke panjang sebelumnya jika perlu, misalnya 10
            $table->string('status_pembayaran', 10)->default('pending')->change();
        });
    }
}
