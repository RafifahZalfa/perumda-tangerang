<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeDefaultPaymentStatusInTransactionsTable extends Migration
{
    public function up()
    {
        Schema::table('transactions', function (Blueprint $table) {
            // ubah default kolom payment_status jadi 'pending'
            $table->string('payment_status')->default('pending')->change();
        });
    }

    public function down()
    {
        Schema::table('transactions', function (Blueprint $table) {
            // kembalikan default ke 'belum bayar'
            $table->string('payment_status')->default('belum bayar')->change();
        });
    }
}
