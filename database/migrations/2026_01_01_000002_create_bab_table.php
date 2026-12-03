<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bab', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('nomor_bab')->unique();
            $table->string('judul_bab');
            $table->text('deskripsi')->nullable();
            $table->text('tujuan_pembelajaran')->nullable();
            $table->text('petunjuk_belajar')->nullable();
            $table->unsignedTinyInteger('urutan')->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bab');
    }
};