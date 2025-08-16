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
        Schema::create('harga_akomodasis', function (Blueprint $table) {
            $table->id();
            $table->string('nama_akomodasi');
            $table->decimal('harga', 12, 2);  // untuk menyimpan harga

            // Menambahkan foreign key untuk kategori, satuan, dan pasar
            $table->foreignId('kategori_id')->constrained()->onDelete('cascade');
            $table->foreignId('satuan_id')->constrained()->onDelete('cascade');
            $table->foreignId('pasar_id')->constrained()->onDelete('cascade');

            // Kolom untuk relasi satuan, kategori, pasar
            $table->dateTime('akomodasi_date')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('harga_akomodasis', function (Blueprint $table) {
            $table->dropForeign(['kategori_id']);
            $table->dropForeign(['satuan_id']);
            $table->dropForeign(['pasar_id']);
            $table->dropColumn('akomodasi_date');
        });
        
        Schema::dropIfExists('harga_akomodasis');
    }
};
