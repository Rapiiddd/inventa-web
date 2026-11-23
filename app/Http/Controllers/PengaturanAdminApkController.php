<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateFotoRequest;
use App\Http\Requests\UpdatePasswordRequest;
use App\Http\Requests\UpdateProfilRequest;
use App\Services\PengaturanAkunService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PengaturanAdminApkController extends Controller
{
    protected PengaturanAkunService $pengaturanService;

    public function __construct(PengaturanAkunService $pengaturanService)
    {
        $this->pengaturanService = $pengaturanService;
    }

    /**
     * Tampilkan halaman pengaturan profil admin aplikasi.
     */
    public function index(): View
    {
        $user = Auth::user();
        return view('admin_apk.pengaturan_admin_apk', compact('user'));
    }

    /**
     * Update informasi profil (username/nama & email).
     */
    public function updateProfil(UpdateProfilRequest $request): RedirectResponse
    {
        /** @var \App\Models\Pengguna $user */
        $user = Auth::user();

        $this->pengaturanService->updateProfil(
            $user,
            $request->validated(),
            $request->ip(),
            $request->userAgent()
        );

        return redirect()->route('pengaturan.index')->with('success', 'Informasi profil berhasil diperbarui.');
    }

    /**
     * Update foto profil.
     */
    public function updateFoto(UpdateFotoRequest $request): RedirectResponse
    {
        /** @var \App\Models\Pengguna $user */
        $user = Auth::user();

        $file = $request->file('foto') ?? $request->file('foto_profil');

        $this->pengaturanService->updateFoto($user, $file);

        return redirect()->route('pengaturan.index')->with('success', 'Foto profil berhasil diperbarui.');
    }

    /**
     * Update password akun.
     */
    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        /** @var \App\Models\Pengguna $user */
        $user = Auth::user();

        $this->pengaturanService->updatePassword(
            $user,
            $request->input('password_baru'),
            $request->ip(),
            $request->userAgent()
        );

        // Regenerasi session agar tetap aman dan pengguna tetap login
        $request->session()->regenerate();

        return redirect()->route('pengaturan.index')->with('success', 'Password berhasil diperbarui. Konfirmasi telah dikirim ke email Anda (periksa juga folder Spam/Junk jika belum muncul di Kotak Masuk).');
    }
}
