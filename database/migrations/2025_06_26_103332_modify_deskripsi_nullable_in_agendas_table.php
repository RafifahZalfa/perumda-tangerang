<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyDeskripsiNullableInAgendasTable extends Migration
{
    public function up()
    {
        Schema::table('agendas', function (Blueprint $table) {
            $table->text('deskripsi')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('agendas', function (Blueprint $table) {
            $table->text('deskripsi')->nullable(false)->change();
        });
    }
}

