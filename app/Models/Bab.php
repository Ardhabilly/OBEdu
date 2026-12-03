<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bab extends Model
{
    protected $table = 'bab';

    protected $fillable = [
        'nomor_bab',
        'judul_bab',
        'deskripsi',
        'tujuan_pembelajaran',
        'petunjuk_belajar',
        'urutan',
    ];

    public function subbab(): HasMany
    {
        return $this->hasMany(Subbab::class, 'bab_id')->orderBy('urutan_global');
    }

    public function bankSoal(): HasMany
    {
        return $this->hasMany(BankSoalKuis::class, 'bab_id');
    }
}