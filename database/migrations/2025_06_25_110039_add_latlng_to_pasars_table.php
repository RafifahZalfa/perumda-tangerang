<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLatlngToPasarsTable extends Migration
{
    public function up()
    {
        Schema::table('pasars', function (Blueprint $table) {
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
            $table->dropColumn(['latitude', 'longitude']);
        });
    }
}
