<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{
    public function up()
{
    Schema::table('pasars', function (Blueprint $table) {
        if (!Schema::hasColumn('pasars', 'kelurahan')) {
            $table->string('kelurahan')->nullable();
        }
        if (!Schema::hasColumn('pasars', 'luas_lahan')) {
            $table->decimal('luas_lahan', 10, 2)->nullable();
        }
        if (!Schema::hasColumn('pasars', 'luas_bangunan')) {
            $table->decimal('luas_bangunan', 10, 2)->nullable();
        }
        if (!Schema::hasColumn('pasars', 'status')) {
            $table->string('status')->nullable();
        }
        if (!Schema::hasColumn('pasars', 'pemilik')) {
            $table->string('pemilik')->nullable();
        }
        if (!Schema::hasColumn('pasars', 'dikelola')) {
            $table->string('dikelola')->nullable();
        }
        if (!Schema::hasColumn('pasars', 'jumlah_kios')) {
            $table->integer('jumlah_kios')->nullable();
        }
        if (!Schema::hasColumn('pasars', 'jumlah_los')) {
            $table->integer('jumlah_los')->nullable();
        }
        if (!Schema::hasColumn('pasars', 'total_ruang_dagang')) {
            $table->integer('total_ruang_dagang')->nullable();
        }
        if (!Schema::hasColumn('pasars', 'jumlah_pkl_luar')) {
            $table->integer('jumlah_pkl_luar')->nullable();
        }
        if (!Schema::hasColumn('pasars', 'latitude')) {
            $table->decimal('latitude', 10, 7)->nullable();
        }
        if (!Schema::hasColumn('pasars', 'longitude')) {
            $table->decimal('longitude', 10, 7)->nullable();
        }
    });
}


public function down()
{
    Schema::table('pasars', function (Blueprint $table) {
        $table->dropColumn([
            'kelurahan', 'luas_lahan', 'luas_bangunan', 'status',
            'pemilik', 'dikelola', 'jumlah_kios', 'jumlah_los',
            'total_ruang_dagang', 'jumlah_pkl_luar', 'latitude', 'longitude'
        ]);
    });
}

};
