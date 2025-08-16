<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('pasars', function (Blueprint $table) {
            $table->string('kelurahan')->nullable();
            $table->integer('luas_lahan')->nullable(); // dalam m2
            $table->integer('luas_bangunan')->nullable(); // dalam m2
            $table->string('status')->nullable();
            $table->string('pemilik')->nullable();
            $table->string('dikelola')->nullable();
            $table->integer('jumlah_kios')->nullable();
            $table->integer('jumlah_los')->nullable();
            $table->integer('total_ruang_dagang')->nullable();
            $table->integer('jumlah_pkl_luar')->nullable();
        });
    }

    public function down()
    {
        Schema::table('pasars', function (Blueprint $table) {
            $table->dropColumn([
                'kelurahan', 'luas_lahan', 'luas_bangunan', 'status',
                'pemilik', 'dikelola', 'jumlah_kios', 'jumlah_los',
                'total_ruang_dagang', 'jumlah_pkl_luar'
            ]);
        });
    }
};