<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BankSoalKuis extends Model
{
    use HasFactory;

    protected $table = 'bank_soal_kuis';

    protected $fillable = [
        'kelas_id',
        'bab_id',
        'jenis_ujian',
        'nomor_urut',
        'tipe_soal',
        'pertanyaan',
        'instruksi_tambahan',
        'embed_geogebra',
        'opsi_a',
        'opsi_b',
        'opsi_c',
        'opsi_d',
        'konfigurasi_soal',
        'kunci_jawaban',
        'bobot',
        'pembahasan',
    ];

    protected $casts = [
        'konfigurasi_soal' => 'array',
        'kunci_jawaban' => 'array',
    ];

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function bab(): BelongsTo
    {
        return $this->belongsTo(Bab::class, 'bab_id');
    }
}