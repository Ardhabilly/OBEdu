<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('riwayat_kuis', function (Blueprint $table) {
            if (!Schema::hasColumn('riwayat_kuis', 'durasi_detik')) {
                $table->unsignedInteger('durasi_detik')->nullable()->after('waktu_pengerjaan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('riwayat_kuis', function (Blueprint $table) {
            if (Schema::hasColumn('riwayat_kuis', 'durasi_detik')) {
                $table->dropColumn('durasi_detik');
            }
        });
    }
};