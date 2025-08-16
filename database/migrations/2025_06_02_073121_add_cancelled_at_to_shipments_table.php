<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('shipments', function (Blueprint $table) {
        $table->timestamp('cancelled_at')->nullable();
        $table->text('cancel_reason')->nullable();
    });    
}

public function down()
{
    Schema::table('shipments', function (Blueprint $table) {
        $table->dropColumn('cancelled_at');
    });
}

};
