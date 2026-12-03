<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pengguna extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'pengguna';

    protected $fillable = [
        'nama',
        'nim_nip',
        'email',
        'kata_sandi',
        'peran',
        'kelas_id',
    ];

    protected $hidden = [
        'kata_sandi',
        'remember_token',
    ];

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function kelasDiampu(): BelongsToMany
    {
        return $this->belongsToMany(Kelas::class, 'dosen_kelas', 'pengguna_id', 'kelas_id')
            ->withTimestamps();
    }

    public function getAuthPassword(): string
    {
        return $this->kata_sandi;
    }

    public function isDosen(): bool
    {
        return $this->peran === 'dosen';
    }

    public function isMahasiswa(): bool
    {
        return $this->peran === 'mahasiswa';
    }

    public function progresBelajar(): HasMany
    {
        return $this->hasMany(ProgresBelajar::class, 'pengguna_id');
    }

    public function riwayatKuis(): HasMany
    {
        return $this->hasMany(RiwayatKuis::class, 'pengguna_id');
    }

    public function hasilRefleksi(): HasMany
    {
        return $this->hasMany(HasilRefleksi::class, 'pengguna_id');
    }
}