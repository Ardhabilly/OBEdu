<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengguna', function (Blueprint $table) {
            $table->foreignId('kelas_id')->nullable()->after('peran')->constrained('kelas')->nullOnDelete();
        });

        Schema::table('bank_soal_kuis', function (Blueprint $table) {
            $table->foreignId('kelas_id')->nullable()->after('id')->constrained('kelas')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('bank_soal_kuis', function (Blueprint $table) {
            $table->dropConstrainedForeignId('kelas_id');
        });

        Schema::table('pengguna', function (Blueprint $table) {
            $table->dropConstrainedForeignId('kelas_id');
        });
    }
};