<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_kuis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengguna_id')->constrained('pengguna')->cascadeOnDelete();
            $table->foreignId('subbab_id')->constrained('subbab')->cascadeOnDelete();
            $table->decimal('skor', 5, 2);
            $table->boolean('status_lulus')->default(false);
            $table->unsignedSmallInteger('percobaan_ke')->default(1);
            $table->timestamp('waktu_pengerjaan')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_kuis');
    }
};