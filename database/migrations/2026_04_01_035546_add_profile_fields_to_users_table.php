<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('tempat_lahir')->nullable()->after('no_hp');
            $table->date('tanggal_lahir')->nullable()->after('tempat_lahir');
            $table->string('jenjang')->nullable()->after('tanggal_lahir'); // S1, D3, D4
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['tempat_lahir', 'tanggal_lahir', 'jenjang']);
        });
    }
};
