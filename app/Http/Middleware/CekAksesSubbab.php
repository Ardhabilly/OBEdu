<?php

namespace App\Http\Middleware;

use App\Models\Subbab;
use App\Services\ProgresBelajarService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekAksesSubbab
{
    public function __construct(protected ProgresBelajarService $progresService)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $emailBypass = [
            'bypass@obe.test',
            'billy.pilkom1@gmail.com',
            'ardha.pilkom2@gmail.com',
        ];

        if (in_array(auth()->user()?->email, $emailBypass, true)) {
            return $next($request);
        }

        $subbab = $request->route('subbab');

        if ($subbab instanceof Subbab) {
            $mahasiswa = auth()->user();

            if (!$this->progresService->bolehAksesSubbab($mahasiswa, $subbab)) {
                $subbabAktif = $this->progresService->ambilSubbabAktif($mahasiswa);

                return redirect()
                    ->route('pembelajaran.subbab', $subbabAktif->id)
                    ->with('peringatan', 'Materi "' . $subbab->judul . '" masih terkunci. Selesaikan tahap sebelumnya terlebih dahulu.');
            }
        }

        return $next($request);
    }
}