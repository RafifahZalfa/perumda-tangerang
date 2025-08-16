<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        DB::statement("ALTER TABLE transactions MODIFY COLUMN payment_method ENUM('qris', 'cod', 'transfer') NOT NULL");
    }
    
    public function down()
    {
        DB::statement("ALTER TABLE transactions MODIFY COLUMN payment_method ENUM('qris', 'cod') NOT NULL");
    }
    
};
