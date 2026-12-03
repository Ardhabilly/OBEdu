<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('progres_belajar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengguna_id')->constrained('pengguna')->cascadeOnDelete();
            $table->foreignId('subbab_id')->constrained('subbab')->cascadeOnDelete();
            $table->enum('status', ['terkunci', 'terbuka', 'selesai'])->default('terkunci');
            $table->decimal('skor_terakhir', 5, 2)->nullable();
            $table->unsignedSmallInteger('jumlah_percobaan')->default(0);
            $table->timestamp('waktu_selesai')->nullable();
            $table->timestamps();

            $table->unique(['pengguna_id', 'subbab_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('progres_belajar');
    }
};