<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bank_soal_kuis', function (Blueprint $table) {
            $table->unsignedInteger('nomor_urut')->default(1)->after('jenis_ujian');
            $table->string('tipe_soal', 40)->default('checkbox')->after('nomor_urut');
            $table->string('instruksi_tambahan')->nullable()->after('pertanyaan');
            $table->text('embed_geogebra')->nullable()->after('instruksi_tambahan');
            $table->json('konfigurasi_soal')->nullable()->after('opsi_d');
            $table->unsignedInteger('bobot')->default(10)->after('kunci_jawaban');

            $table->text('opsi_a')->nullable()->change();
            $table->text('opsi_b')->nullable()->change();
            $table->text('opsi_c')->nullable()->change();
            $table->text('opsi_d')->nullable()->change();
        });

        DB::statement('ALTER TABLE bank_soal_kuis MODIFY kunci_jawaban JSON NOT NULL');

        Schema::table('riwayat_kuis', function (Blueprint $table) {
            $table->decimal('skor_otomatis', 5, 2)->nullable()->after('skor');
            $table->string('file_lembar_jawaban')->nullable()->after('percobaan_ke');
            $table->text('catatan_dosen')->nullable()->after('file_lembar_jawaban');
        });

        DB::statement('ALTER TABLE detail_jawaban_kuis MODIFY jawaban_pengguna JSON NULL');

        Schema::table('detail_jawaban_kuis', function (Blueprint $table) {
            $table->decimal('skor_diperoleh', 5, 2)->default(0)->after('is_benar');
        });
    }

    public function down(): void
    {
        Schema::table('detail_jawaban_kuis', function (Blueprint $table) {
            $table->dropColumn('skor_diperoleh');
        });

        Schema::table('riwayat_kuis', function (Blueprint $table) {
            $table->dropColumn(['skor_otomatis', 'file_lembar_jawaban', 'catatan_dosen']);
        });

        Schema::table('bank_soal_kuis', function (Blueprint $table) {
            $table->dropColumn([
                'nomor_urut',
                'tipe_soal',
                'instruksi_tambahan',
                'embed_geogebra',
                'konfigurasi_soal',
                'bobot',
            ]);
        });
    }
};