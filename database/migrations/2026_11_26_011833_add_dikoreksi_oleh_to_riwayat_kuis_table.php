<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('riwayat_kuis', function (Blueprint $table) {
            $table->string('dikoreksi_oleh')->nullable()->after('catatan_dosen');
        });
    }

    public function down(): void
    {
        Schema::table('riwayat_kuis', function (Blueprint $table) {
            $table->dropColumn('dikoreksi_oleh');
        });
    }
};