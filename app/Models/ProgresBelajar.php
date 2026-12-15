<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgresBelajar extends Model
{
    protected $table = 'progres_belajar';

    protected $fillable = [
        'pengguna_id',
        'subbab_id',
        'status',
        'data_latihan',
        'data_aktivitas',
    ];

    protected $casts = [
        'data_latihan' => 'array',
        'data_aktivitas' => 'array',
    ];

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }

    public function subbab(): BelongsTo
    {
        return $this->belongsTo(Subbab::class, 'subbab_id');
    }
}