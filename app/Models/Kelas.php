<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Kelas extends Model
{
    protected $table = 'kelas';

    protected $fillable = [
        'nama_kelas',
        'tahun_akademik',
        'token_kelas',
        'token_dosen',
        'deskripsi',
        'status_aktif',
    ];

    protected $casts = [
        'status_aktif' => 'boolean',
    ];

    public static function buatTokenUnik(): string
    {
        do {
            $token = strtoupper('ALJ-' . date('Y') . '-' . Str::random(4));
        } while (self::where('token_kelas', $token)->orWhere('token_dosen', $token)->exists());

        return $token;
    }

    public static function buatTokenDosenUnik(): string
    {
        do {
            $token = strtoupper('DSN-' . date('Y') . '-' . Str::random(4));
        } while (self::where('token_dosen', $token)->orWhere('token_kelas', $token)->exists());

        return $token;
    }

    /**
     * Menyalin seluruh soal kuis bawaan (kelas_id = null) ke dalam kelas ini.
     */
    public function salinSoalBawaan(): void
    {
        $soalBawaan = BankSoalKuis::whereNull('kelas_id')
            ->orderBy('bab_id')
            ->orderBy('nomor_urut')
            ->get();

        foreach ($soalBawaan as $soal) {
            BankSoalKuis::create([
                'kelas_id' => $this->id,
                'bab_id' => $soal->bab_id,
                'jenis_ujian' => $soal->jenis_ujian,
                'nomor_urut' => $soal->nomor_urut,
                'tipe_soal' => $soal->tipe_soal,
                'pertanyaan' => $soal->pertanyaan,
                'instruksi_tambahan' => $soal->instruksi_tambahan,
                'embed_geogebra' => $soal->embed_geogebra,
                'opsi_a' => $soal->opsi_a,
                'opsi_b' => $soal->opsi_b,
                'opsi_c' => $soal->opsi_c,
                'opsi_d' => $soal->opsi_d,
                'konfigurasi_soal' => $soal->konfigurasi_soal,
                'kunci_jawaban' => $soal->kunci_jawaban,
                'bobot' => $soal->bobot,
                'pembahasan' => $soal->pembahasan,
            ]);
        }
    }

    public function dosen(): BelongsToMany
    {
        return $this->belongsToMany(Pengguna::class, 'dosen_kelas', 'kelas_id', 'pengguna_id')
            ->withTimestamps();
    }

    public function mahasiswa(): HasMany
    {
        return $this->hasMany(Pengguna::class, 'kelas_id')->where('peran', 'mahasiswa');
    }

    public function bankSoal(): HasMany
    {
        return $this->hasMany(BankSoalKuis::class, 'kelas_id');
    }
}