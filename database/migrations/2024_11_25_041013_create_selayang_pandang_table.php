<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSelayangPandangTable extends Migration
{
    public function up()
    {
        Schema::create('selayang_pandang', function (Blueprint $table) {
            $table->id();
            $table->string('judul_1');
            $table->text('deskripsi_1');
            $table->string('judul_2');
            $table->text('deskripsi_2');
            $table->string('foto_selayang')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('selayang_pandang');
    }
}