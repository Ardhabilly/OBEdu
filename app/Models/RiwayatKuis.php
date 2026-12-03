<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RiwayatKuis extends Model
{
    protected $table = 'riwayat_kuis';

    protected $fillable = [
        'pengguna_id',
        'subbab_id',
        'percobaan_ke',
        'skor',
        'skor_otomatis',
        'status_lulus',
        'file_lembar_jawaban',
        'catatan_dosen',
        'dikoreksi_oleh',
        'waktu_pengerjaan',
        'durasi_detik',
    ];

    protected $casts = [
        'skor' => 'decimal:2',
        'skor_otomatis' => 'decimal:2',
        'status_lulus' => 'boolean',
        'waktu_pengerjaan' => 'datetime',
    ];

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }

    public function subbab(): BelongsTo
    {
        return $this->belongsTo(Subbab::class, 'subbab_id');
    }

    public function detailJawaban(): HasMany
    {
        return $this->hasMany(DetailJawabanKuis::class, 'riwayat_kuis_id');
    }

    public function getDurasiFormatAttribute(): ?string
    {
        if ($this->durasi_detik === null) {
            return null;
        }

        $totalDetik = (int) $this->durasi_detik;
        $jam = intdiv($totalDetik, 3600);
        $menit = intdiv($totalDetik % 3600, 60);
        $detik = $totalDetik % 60;

        $bagian = [];
        if ($jam > 0) {
            $bagian[] = $jam . ' jam';
        }
        if ($menit > 0) {
            $bagian[] = $menit . ' menit';
        }
        if ($detik > 0 || empty($bagian)) {
            $bagian[] = $detik . ' detik';
        }

        return implode(' ', $bagian);
    }

    public function getDurasiSingkatAttribute(): ?string
    {
        if ($this->durasi_detik === null) {
            return null;
        }

        $totalDetik = (int) $this->durasi_detik;
        $jam = intdiv($totalDetik, 3600);
        $menit = intdiv($totalDetik % 3600, 60);
        $detik = $totalDetik % 60;

        if ($jam > 0) {
            return sprintf('%dj %dm %dd', $jam, $menit, $detik);
        }

        return sprintf('%dm %dd', $menit, $detik);
    }

    /**
     * Format nilai dinamis: bulat tanpa .00 jika utuh (95), maksimal 2 desimal jika pecahan (86.67).
     */
    public static function formatNilai(float|int|string|null $nilai, int $maksDesimal = 2): string
    {
        if ($nilai === null || $nilai === '') {
            return '-';
        }

        $angka = round((float) $nilai, $maksDesimal);
        if ($angka == 0.0) {
            $angka = 0.0;
        }

        $terformat = number_format($angka, $maksDesimal, '.', '');

        return rtrim(rtrim($terformat, '0'), '.');
    }
}