<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subbab', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bab_id')->nullable()->constrained('bab')->cascadeOnDelete();
            $table->string('kode_subbab', 20);
            $table->string('judul');
            $table->enum('jenis', ['materi', 'rangkuman', 'kuis', 'refleksi', 'evaluasi_akhir']);
            $table->string('nama_view_blade');
            $table->unsignedTinyInteger('batas_lulus')->default(70);
            $table->unsignedSmallInteger('urutan_global')->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subbab');
    }
};