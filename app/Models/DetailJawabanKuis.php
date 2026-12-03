<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailJawabanKuis extends Model
{
    protected $table = 'detail_jawaban_kuis';

    protected $fillable = [
        'riwayat_kuis_id',
        'bank_soal_kuis_id',
        'jawaban_pengguna',
        'is_benar',
        'skor_diperoleh',
    ];

    protected $casts = [
        'jawaban_pengguna' => 'array',
        'is_benar' => 'boolean',
        'skor_diperoleh' => 'decimal:2',
    ];

    public function riwayat(): BelongsTo
    {
        return $this->belongsTo(RiwayatKuis::class, 'riwayat_kuis_id');
    }

    public function soal(): BelongsTo
    {
        return $this->belongsTo(BankSoalKuis::class, 'bank_soal_kuis_id');
    }
}