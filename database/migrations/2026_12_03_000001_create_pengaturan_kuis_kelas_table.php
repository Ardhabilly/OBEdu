<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaturan_kuis_kelas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $table->foreignId('subbab_id')->constrained('subbab')->cascadeOnDelete();
            $table->unsignedSmallInteger('alokasi_waktu')->default(45);
            $table->unsignedTinyInteger('batas_lulus')->default(70);
            $table->timestamps();

            $table->unique(['kelas_id', 'subbab_id'], 'unik_pengaturan_kuis_kelas');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan_kuis_kelas');
    }
};