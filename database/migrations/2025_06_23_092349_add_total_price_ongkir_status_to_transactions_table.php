<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (!Schema::hasColumn('transactions', 'total_price')) {
                $table->integer('total_price')->default(0)->after('payment_status');
            }
            if (!Schema::hasColumn('transactions', 'ongkir')) {
                $table->integer('ongkir')->default(0)->after('total_price');
            }
            if (!Schema::hasColumn('transactions', 'status')) {
                $table->string('status')->default('belum bayar')->after('ongkir');
            }
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['total_price', 'ongkir', 'status']);
        });
    }
};
