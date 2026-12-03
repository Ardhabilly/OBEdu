<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hasil_refleksi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengguna_id')->constrained('pengguna')->cascadeOnDelete();
            $table->foreignId('bab_id')->constrained('bab')->cascadeOnDelete();
            $table->text('jawaban_refleksi');
            $table->timestamp('waktu_kirim')->useCurrent();
            $table->timestamps();

            $table->unique(['pengguna_id', 'bab_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_refleksi');
    }
};