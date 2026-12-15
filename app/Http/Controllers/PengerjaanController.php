<?php

namespace App\Http\Controllers;

use App\Models\ProgresBelajar;
use App\Models\Subbab;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PengerjaanController extends Controller
{
    private function kolomPengerjaan(Subbab $subbab, string $jenis): string
    {
        $daftarSubbab = [
            'latihan' => ['1.1', '1.2', '1.3', '1.4', '2.2', '3.1', '3.2', '3.3', '4.1', '4.2', '4.3'],
            'aktivitas' => ['1.1', '1.2', '1.3', '1.4', '2.2', '3.3', '4.3'],
        ];

        abort_unless($subbab->jenis === 'materi'
            && in_array($subbab->kode_subbab, $daftarSubbab[$jenis] ?? [], true), 404);

        return $jenis === 'latihan' ? 'data_latihan' : 'data_aktivitas';
    }

    public function ambil(Subbab $subbab, string $jenis): JsonResponse
    {
        $kolom = $this->kolomPengerjaan($subbab, $jenis);
        $progres = ProgresBelajar::where('pengguna_id', auth()->id())
            ->where('subbab_id', $subbab->id)
            ->firstOrFail();
        $data = $progres->{$kolom} ?? [];

        return response()->json([
            'versi' => $data['versi'] ?? 0,
            'jawaban' => $data['draf']['jawaban'] ?? [],
        ])->header('Cache-Control', 'no-store');
    }

    public function simpan(Request $request, Subbab $subbab, string $jenis): JsonResponse
    {
        $kolom = $this->kolomPengerjaan($subbab, $jenis);
        $valid = $request->validate([
            'versi' => ['required', 'integer', 'min:0'],
            'jawaban' => ['present', 'array', 'max:500'],
            'jawaban.*' => ['nullable', 'string', 'max:500'],
        ]);

        foreach (array_keys($valid['jawaban']) as $kunci) {
            if (!preg_match('/\A[A-Za-z0-9_-]{1,100}\z/', (string) $kunci)) {
                throw ValidationException::withMessages(['jawaban' => 'Identitas kolom jawaban tidak valid.']);
            }
        }

        return DB::transaction(function () use ($subbab, $kolom, $valid) {
            $progres = ProgresBelajar::where('pengguna_id', auth()->id())
                ->where('subbab_id', $subbab->id)
                ->lockForUpdate()
                ->firstOrFail();
            $data = $progres->{$kolom} ?? [];
            $versi = (int) ($data['versi'] ?? 0);

            // Tolak draf lama agar tidak menimpa perubahan dari perangkat lain.
            if ((int) $valid['versi'] !== $versi) {
                return response()->json([
                    'pesan' => 'Draf telah diperbarui. Ambil data terbaru sebelum menyimpan kembali.',
                    'versi' => $versi,
                    'jawaban' => $data['draf']['jawaban'] ?? [],
                ], 409);
            }

            // Simpan jawaban saja, bukan nilai atau status kelulusan dari peramban.
            $data['draf'] = ['jawaban' => $valid['jawaban']];
            $data['versi'] = $versi + 1;
            $progres->{$kolom} = $data;
            $progres->save();

            return response()->json(['versi' => $data['versi']]);
        });
    }
}
