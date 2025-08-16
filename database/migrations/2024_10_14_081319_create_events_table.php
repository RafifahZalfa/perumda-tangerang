<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
    Schema::create('events', function (Blueprint $table) {
        $table->id();
        $table->string('title'); // Judul event
        $table->text('description'); // Deskripsi event
        $table->dateTime('event_date'); // Tanggal dan waktu event
        $table->string('location'); // Lokasi event
        $table->string('image_path'); // Foto event
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
