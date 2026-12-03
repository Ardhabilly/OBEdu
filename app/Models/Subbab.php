<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subbab extends Model
{
    protected $table = 'subbab';

    protected $fillable = [
        'bab_id',
        'kode_subbab',
        'judul',
        'jenis',
        'nama_view_blade',
        'batas_lulus',
        'urutan_global',
    ];

    public function bab(): BelongsTo
    {
        return $this->belongsTo(Bab::class, 'bab_id');
    }

    public function progresBelajar(): HasMany
    {
        return $this->hasMany(ProgresBelajar::class, 'subbab_id');
    }
}