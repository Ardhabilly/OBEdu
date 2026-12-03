<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_jawaban_kuis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('riwayat_kuis_id')->constrained('riwayat_kuis')->cascadeOnDelete();
            $table->foreignId('bank_soal_kuis_id')->constrained('bank_soal_kuis')->cascadeOnDelete();
            $table->enum('jawaban_pengguna', ['A', 'B', 'C', 'D'])->nullable();
            $table->boolean('is_benar')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_jawaban_kuis');
    }
};