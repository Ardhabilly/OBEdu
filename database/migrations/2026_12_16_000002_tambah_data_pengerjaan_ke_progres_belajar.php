<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('progres_belajar', function (Blueprint $table) {
            $table->json('data_latihan')->nullable()->after('status');
            $table->json('data_aktivitas')->nullable()->after('data_latihan');
        });
    }

    public function down(): void
    {
        Schema::table('progres_belajar', function (Blueprint $table) {
            $table->dropColumn(['data_latihan', 'data_aktivitas']);
        });
    }
};
