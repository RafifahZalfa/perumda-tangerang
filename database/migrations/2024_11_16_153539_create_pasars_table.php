<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePasarsTable extends Migration
{
    public function up()
    {
        Schema::create('pasars', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pasar');
            $table->string('lokasi');
            $table->integer('kapasitas');
            $table->text('deskripsi'); 
            $table->string('foto_pasar');
            $table->timestamps();
        });
        
    }

    public function down()
    {
        Schema::dropIfExists('pasars');
    }
}
