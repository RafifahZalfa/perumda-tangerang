<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'district')) {
                $table->string('district')->nullable()->after('email');
            }

            if (!Schema::hasColumn('users', 'subdistrict')) {
                $table->string('subdistrict')->nullable()->after('district');
            }

            if (!Schema::hasColumn('users', 'address_detail')) {
                $table->text('address_detail')->nullable()->after('subdistrict');
            }

            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone')->nullable()->after('address_detail');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['district', 'subdistrict', 'address_detail', 'phone']);
        });
    }
};
