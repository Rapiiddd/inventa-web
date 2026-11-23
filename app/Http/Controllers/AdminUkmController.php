<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAdminUkmRequest;
use App\Http\Requests\UpdateAdminUkmRequest;
use App\Services\AkunAdminUkmService;
use Illuminate\Http\Request;

class AdminUkmController extends Controller
{
    protected AkunAdminUkmService $service;

    public function __construct(AkunAdminUkmService $service)
    {
        $this->service = $service;
    }

    /**
     * Halaman index daftar admin UKM
     */
    public function index(Request $request)
    {
        $stats = $this->service->getSummaryStats();
        $ukms = $this->service->getAllUkms();

        $filters = [
            'search' => $request->query('search'),
            'ukm_id' => $request->query('ukm_id'),
            'status' => $request->query('status'),
            'sort' => $request->query('sort', 'terbaru'),
        ];

        $admins = $this->service->getPaginatedAdmins($filters);

        return view('admin_apk.manajemen_admin.manajemen_admin', compact('stats', 'admins', 'filters', 'ukms'));
    }

    /**
     * Halaman form tambah admin UKM
     */
    public function create()
    {
        $ukms = $this->service->getAvailableUkms();
        return view('admin_apk.manajemen_admin.form_adminukm', compact('ukms'));
    }

    /**
     * Simpan admin UKM baru
     */
    public function store(StoreAdminUkmRequest $request)
    {
        $this->service->createAdmin(
            $request->validated(),
            $request->file('foto_profil')
        );

        return redirect()->route('create_adminukm')->with('success', 'Akun Admin UKM berhasil ditambahkan.');
    }

    /**
     * Halaman form edit admin UKM
     */
    public function edit(int $id)
    {
        $admin = $this->service->findAdminUkm($id);
        $ukms = $this->service->getAvailableUkms($admin->id);

        return view('admin_apk.manajemen_admin.edit', compact('admin', 'ukms'));
    }

    /**
     * Perbarui data admin UKM
     */
    public function update(UpdateAdminUkmRequest $request, int $id)
    {
        $admin = $this->service->findAdminUkm($id);

        $this->service->updateAdmin(
            $admin,
            $request->validated(),
            $request->file('foto_profil'),
            $request->ip(),
            $request->userAgent()
        );

        return redirect()->route('manajemen_admin')->with('success', 'Data akun Admin UKM berhasil diperbarui.');
    }

    /**
     * Toggle status aktif/nonaktif
     */
    public function toggleStatus(int $id)
    {
        $admin = $this->service->findAdminUkm($id);
        $newStatus = $this->service->toggleStatus($admin);

        $statusText = $newStatus ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Akun {$admin->nama} berhasil {$statusText}.");
    }

    /**
     * Hapus akun (tampil = false)
     */
    public function destroy(int $id)
    {
        $admin = $this->service->findAdminUkm($id);
        $this->service->deleteAdmin($admin);

        return back()->with('success', "Akun {$admin->nama} berhasil dihapus.");
    }

    /**
     * Reset kata sandi admin UKM
     */
    public function resetPassword(int $id)
    {
        $admin = $this->service->findAdminUkm($id);
        $newPassword = $this->service->resetPassword($admin);

        return back()->with([
            'success' => "Kata sandi untuk {$admin->nama} berhasil direset dan telah dikirim ke email {$admin->email}.",
            'reset_password_value' => $newPassword,
            'reset_user_email' => $admin->email,
        ]);
    }
}

