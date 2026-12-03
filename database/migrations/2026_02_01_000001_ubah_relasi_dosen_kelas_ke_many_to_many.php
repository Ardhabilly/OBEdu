<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Buat tabel pivot dosen_kelas (many-to-many)
        Schema::create('dosen_kelas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $table->foreignId('pengguna_id')->constrained('pengguna')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['kelas_id', 'pengguna_id']);
        });

        // 2. Tambahkan kolom token_dosen pada tabel kelas
        Schema::table('kelas', function (Blueprint $table) {
            $table->string('token_dosen', 20)->nullable()->unique()->after('token_kelas');
        });

        // 3. Salin data dosen_id lama ke tabel dosen_kelas & generate token_dosen
        $semuaKelas = DB::table('kelas')->get();
        $sekarang = now();

        foreach ($semuaKelas as $kls) {
            if (!empty($kls->dosen_id)) {
                DB::table('dosen_kelas')->insertOrIgnore([
                    'kelas_id' => $kls->id,
                    'pengguna_id' => $kls->dosen_id,
                    'created_at' => $sekarang,
                    'updated_at' => $sekarang,
                ]);
            }

            do {
                $tokenDosen = strtoupper('DSN-' . date('Y') . '-' . Str::random(4));
            } while (
                DB::table('kelas')
                    ->where('token_dosen', $tokenDosen)
                    ->orWhere('token_kelas', $tokenDosen)
                    ->exists()
            );

            DB::table('kelas')
                ->where('id', $kls->id)
                ->update(['token_dosen' => $tokenDosen]);
        }

        // 4. Jadikan token_dosen wajib terisi dan hapus kolom dosen_id
        Schema::table('kelas', function (Blueprint $table) {
            $table->string('token_dosen', 20)->nullable(false)->change();

            if (Schema::hasColumn('kelas', 'dosen_id')) {
                $table->dropConstrainedForeignId('dosen_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('kelas', function (Blueprint $table) {
            $table->foreignId('dosen_id')->nullable()->after('id')->constrained('pengguna')->cascadeOnDelete();
        });

        $relasiPertama = DB::table('dosen_kelas')
            ->select('kelas_id', DB::raw('MIN(pengguna_id) as pengguna_id'))
            ->groupBy('kelas_id')
            ->get();

        foreach ($relasiPertama as $rel) {
            DB::table('kelas')
                ->where('id', $rel->kelas_id)
                ->update(['dosen_id' => $rel->pengguna_id]);
        }

        Schema::table('kelas', function (Blueprint $table) {
            if (Schema::hasColumn('kelas', 'token_dosen')) {
                $table->dropUnique(['token_dosen']);
                $table->dropColumn('token_dosen');
            }
        });

        Schema::dropIfExists('dosen_kelas');
    }
};