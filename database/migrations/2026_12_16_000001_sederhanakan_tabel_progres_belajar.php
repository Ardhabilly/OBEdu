<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('progres_belajar', function (Blueprint $table) {
            $table->dropColumn(['skor_terakhir', 'jumlah_percobaan', 'waktu_selesai']);
        });
    }

    public function down(): void
    {
        Schema::table('progres_belajar', function (Blueprint $table) {
            $table->decimal('skor_terakhir', 5, 2)->nullable();
            $table->unsignedSmallInteger('jumlah_percobaan')->default(0);
            $table->timestamp('waktu_selesai')->nullable();
        });
    }
};
