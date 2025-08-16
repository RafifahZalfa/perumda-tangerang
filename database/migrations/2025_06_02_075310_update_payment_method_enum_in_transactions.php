<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdatePaymentMethodEnumInTransactions extends Migration
{
    public function up()
    {
        DB::statement("ALTER TABLE transactions MODIFY payment_method ENUM('qris', 'cod', 'transfer') NOT NULL");
    }

    public function down()
    {
        DB::statement("ALTER TABLE transactions MODIFY payment_method ENUM('qris', 'cod', 'transfer') NOT NULL");
        // Jika sebelumnya hanya 'qris', bisa kembalikan ke:
        // DB::statement("ALTER TABLE transactions MODIFY payment_method ENUM('qris') NOT NULL");
    }
}
