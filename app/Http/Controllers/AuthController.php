<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Services\ProgresBelajarService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(protected ProgresBelajarService $progresService)
    {
    }

    public function tampilkanLogin(): View
    {
        return view('auth.login');
    }

    public function prosesLogin(Request $request): RedirectResponse
    {
        $kredensial = $request->validate([
            'email' => ['required', 'email'],
            'kata_sandi' => ['required', 'string'],
        ]);

        if (Auth::attempt(['email' => $kredensial['email'], 'password' => $kredensial['kata_sandi']], $request->boolean('ingat_saya'))) {
            $request->session()->regenerate();

            if (auth()->user()->isDosen()) {
                return redirect()->intended(route('dosen.dashboard'));
            }

            return redirect()->intended(route('mahasiswa.dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi yang Anda masukkan tidak sesuai.',
        ])->onlyInput('email');
    }

    public function tampilkanRegister(): View
    {
        return view('auth.register');
    }

    public function prosesRegister(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'nim_nip' => ['required', 'string', 'max:30', 'unique:pengguna,nim_nip'],
            'email' => ['required', 'email', 'max:255', 'unique:pengguna,email'],
            'kata_sandi' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $mahasiswa = Pengguna::create([
            'nama' => $data['nama'],
            'nim_nip' => $data['nim_nip'],
            'email' => $data['email'],
            'kata_sandi' => Hash::make($data['kata_sandi']),
            'peran' => 'mahasiswa',
            'kelas_id' => null,
        ]);

        $this->progresService->inisialisasiProgresMahasiswa($mahasiswa);

        Auth::login($mahasiswa);
        $request->session()->regenerate();

        return redirect()->route('mahasiswa.dashboard')
            ->with('sukses', 'Akun berhasil dibuat! Anda sudah dapat mempelajari materi atau memasukkan token kelas dari dosen.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda');
    }
}