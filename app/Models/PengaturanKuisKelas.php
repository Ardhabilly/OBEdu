<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Schema;

class PengaturanKuisKelas extends Model
{
    protected $table = 'pengaturan_kuis_kelas';

    protected $fillable = [
        'kelas_id',
        'subbab_id',
        'alokasi_waktu',
        'batas_lulus',
    ];

    protected $casts = [
        'alokasi_waktu' => 'integer',
        'batas_lulus' => 'integer',
    ];

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function subbab(): BelongsTo
    {
        return $this->belongsTo(Subbab::class, 'subbab_id');
    }

    /**
     * Mengambil pengaturan alokasi waktu & batas lulus untuk kelas dan subbab ujian tertentu.
     * Jika dosen belum mengatur secara khusus, otomatis menggunakan nilai bawaan subbab.
     */
    public static function ambilUntukKelasDanSubbab(?int $kelasId, Subbab $subbab): array
    {
        $waktuDefault = $subbab->jenis === 'evaluasi_akhir' ? 90 : 45;
        $batasDefault = (int) ($subbab->batas_lulus ?? ($subbab->jenis === 'evaluasi_akhir' ? 75 : 70));

        if ($kelasId && Schema::hasTable('pengaturan_kuis_kelas')) {
            $pengaturan = static::where('kelas_id', $kelasId)
                ->where('subbab_id', $subbab->id)
                ->first();

            if ($pengaturan) {
                return [
                    'alokasi_waktu' => (int) $pengaturan->alokasi_waktu,
                    'batas_lulus' => (int) $pengaturan->batas_lulus,
                    'sudah_diatur' => true,
                ];
            }
        }

        return [
            'alokasi_waktu' => $waktuDefault,
            'batas_lulus' => $batasDefault,
            'sudah_diatur' => false,
        ];
    }
}