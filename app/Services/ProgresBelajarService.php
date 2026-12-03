<?php

namespace App\Services;

use App\Models\Bab;
use App\Models\Pengguna;
use App\Models\ProgresBelajar;
use App\Models\Subbab;

class ProgresBelajarService
{
    /**
     * Membuat data progres awal untuk mahasiswa baru (semua subbab terkunci hingga Pengenalan Bab dibuka).
     */
    public function inisialisasiProgresMahasiswa(Pengguna $mahasiswa): void
    {
        $semuaSubbab = Subbab::orderBy('urutan_global')->get();

        foreach ($semuaSubbab as $subbab) {
            ProgresBelajar::firstOrCreate(
                [
                    'pengguna_id' => $mahasiswa->id,
                    'subbab_id' => $subbab->id,
                ],
                [
                    'status' => 'terkunci',
                ]
            );
        }
    }

    /**
     * Membuka akses subbab pertama pada suatu bab ketika mahasiswa menekan "Mulai Belajar" di Pengenalan Bab.
     */
    public function bukaSubbabPertamaBab(Pengguna $mahasiswa, Bab $bab): ?Subbab
    {
        $subbabPertama = $bab->subbab()->orderBy('urutan_global')->first();

        if (!$subbabPertama) {
            return null;
        }

        $progres = ProgresBelajar::firstOrCreate(
            [
                'pengguna_id' => $mahasiswa->id,
                'subbab_id' => $subbabPertama->id,
            ],
            [
                'status' => 'terkunci',
            ]
        );

        if ($progres->status === 'terkunci') {
            $progres->update(['status' => 'terbuka']);
        }

        return $subbabPertama;
    }

    /**
     * Mengambil subbab yang sedang aktif (terbuka), berikutnya setelah yang selesai, atau subbab pertama.
     */
    public function ambilSubbabAktif(Pengguna $mahasiswa): ?Subbab
    {
        $progresTerbuka = ProgresBelajar::with('subbab')
            ->where('pengguna_id', $mahasiswa->id)
            ->where('status', 'terbuka')
            ->get()
            ->filter(fn ($item) => $item->subbab !== null)
            ->sortBy(fn ($item) => $item->subbab->urutan_global)
            ->first();

        if ($progresTerbuka) {
            return $progresTerbuka->subbab;
        }

        $progresSelesaiTerakhir = ProgresBelajar::with('subbab')
            ->where('pengguna_id', $mahasiswa->id)
            ->where('status', 'selesai')
            ->get()
            ->filter(fn ($item) => $item->subbab !== null)
            ->sortByDesc(fn ($item) => $item->subbab->urutan_global)
            ->first();

        if ($progresSelesaiTerakhir) {
            $berikutnya = Subbab::where('urutan_global', $progresSelesaiTerakhir->subbab->urutan_global + 1)->first();
            return $berikutnya ?? $progresSelesaiTerakhir->subbab;
        }

        return Subbab::orderBy('urutan_global')->first();
    }

    /**
     * Memeriksa apakah mahasiswa diperbolehkan mengakses subbab tertentu.
     */
    public function bolehAksesSubbab(Pengguna $mahasiswa, Subbab $subbab): bool
    {
        $progres = ProgresBelajar::where('pengguna_id', $mahasiswa->id)
            ->where('subbab_id', $subbab->id)
            ->first();

        return $progres && in_array($progres->status, ['terbuka', 'selesai'], true);
    }

    /**
     * Menandai subbab selesai dan membuka subbab berikutnya (jika masih dalam bab yang sama atau Evaluasi Akhir).
     */
    public function selesaikanSubbab(Pengguna $mahasiswa, Subbab $subbab, float $skor = 100): ?Subbab
    {
        $progres = ProgresBelajar::where('pengguna_id', $mahasiswa->id)
            ->where('subbab_id', $subbab->id)
            ->firstOrFail();

        $progres->update([
            'status' => 'selesai',
            'skor_terakhir' => $skor,
            'jumlah_percobaan' => $progres->jumlah_percobaan + 1,
            'waktu_selesai' => now(),
        ]);

        $subbabBerikutnya = Subbab::where('urutan_global', $subbab->urutan_global + 1)->first();

        if ($subbabBerikutnya) {
            $progresBerikutnya = ProgresBelajar::firstOrCreate(
                [
                    'pengguna_id' => $mahasiswa->id,
                    'subbab_id' => $subbabBerikutnya->id,
                ],
                ['status' => 'terkunci']
            );

            // Jika pindah ke bab baru, biarkan subbab pertamanya tetap terkunci sampai Pengenalan Bab dibuka
            $pindahBabBaru = $subbabBerikutnya->bab_id !== null
                && $subbabBerikutnya->bab_id !== $subbab->bab_id;

            if (!$pindahBabBaru && $progresBerikutnya->status === 'terkunci') {
                $progresBerikutnya->update(['status' => 'terbuka']);
            }
        }

        return $subbabBerikutnya;
    }

    /**
     * Mengambil struktur kurikulum lengkap beserta status progres untuk sidebar mahasiswa.
     */
    public function ambilDataSidebar(Pengguna $mahasiswa): array
    {
        $petaProgres = ProgresBelajar::where('pengguna_id', $mahasiswa->id)
            ->pluck('status', 'subbab_id');

        $daftarBabMentah = Bab::with('subbab')->orderBy('urutan')->get();
        $babSebelumnyaSelesai = true;

        $daftarBab = $daftarBabMentah->map(function ($bab, $idx) use ($petaProgres, &$babSebelumnyaSelesai) {
            $bab->daftar_item = $bab->subbab->map(function ($item) use ($petaProgres) {
                $item->status_progres = $petaProgres[$item->id] ?? 'terkunci';
                return $item;
            });

            $adaItemTerbuka = $bab->daftar_item->contains(fn ($i) => $i->status_progres !== 'terkunci');
            $bab->bab_terbuka = ($idx === 0) || $adaItemTerbuka || $babSebelumnyaSelesai;

            $babSebelumnyaSelesai = $bab->daftar_item->isNotEmpty()
                && $bab->daftar_item->every(fn ($i) => $i->status_progres === 'selesai');

            return $bab;
        });

        $evaluasiAkhir = Subbab::where('jenis', 'evaluasi_akhir')->first();
        if ($evaluasiAkhir) {
            $evaluasiAkhir->status_progres = $petaProgres[$evaluasiAkhir->id] ?? 'terkunci';
        }

        $totalItem = Subbab::count();
        $totalSelesai = $petaProgres->filter(fn ($st) => $st === 'selesai')->count();
        $persentase = $totalItem > 0 ? round(($totalSelesai / $totalItem) * 100) : 0;

        return [
            'daftarBab' => $daftarBab,
            'evaluasiAkhir' => $evaluasiAkhir,
            'persentaseProgres' => $persentase,
        ];
    }
}