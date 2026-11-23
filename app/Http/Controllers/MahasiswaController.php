<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMahasiswaRequest;
use App\Http\Requests\UpdateMahasiswaRequest;
use App\Services\AkunMahasiswaService;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    protected AkunMahasiswaService $service;

    public function __construct(AkunMahasiswaService $service)
    {
        $this->service = $service;
    }

    /**
     * Halaman daftar akun mahasiswa
     */
    public function index(Request $request)
    {
        $stats = $this->service->getSummaryStats();

        $filters = [
            'search' => $request->query('search'),
            'status' => $request->query('status'),
            'sort'   => $request->query('sort', 'terbaru'),
        ];

        $mahasiswas = $this->service->getPaginatedMahasiswa($filters);

        return view('admin_apk.manajemen_user.manajemen_user', compact('stats', 'mahasiswas', 'filters'));
    }

    /**
     * Halaman form tambah mahasiswa
     */
    public function create()
    {
        return view('admin_apk.manajemen_user.form_userbiasa');
    }

    /**
     * Simpan mahasiswa baru
     */
    public function store(StoreMahasiswaRequest $request)
    {
        $this->service->createMahasiswa(
            $request->validated(),
            $request->file('foto_profil')
        );

        return redirect()->route('mahasiswa.create')
            ->with('success', 'Akun mahasiswa berhasil ditambahkan.');
    }

    /**
     * Halaman form edit mahasiswa
     */
    public function edit(int $id)
    {
        $mahasiswa = $this->service->findMahasiswa($id);

        return view('admin_apk.manajemen_user.edit_mahasiswa', compact('mahasiswa'));
    }

    /**
     * Perbarui data mahasiswa
     */
    public function update(UpdateMahasiswaRequest $request, int $id)
    {
        $mahasiswa = $this->service->findMahasiswa($id);

        $this->service->updateMahasiswa(
            $mahasiswa,
            $request->validated(),
            $request->file('foto_profil'),
            $request->ip(),
            $request->userAgent()
        );

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data akun mahasiswa berhasil diperbarui.');
    }

    /**
     * Toggle status aktif/nonaktif
     */
    public function toggleStatus(int $id)
    {
        $mahasiswa = $this->service->findMahasiswa($id);
        $newStatus = $this->service->toggleStatus($mahasiswa);

        $statusText = $newStatus ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Akun {$mahasiswa->nama} berhasil {$statusText}.");
    }

    /**
     * Hapus akun (tampil = false)
     */
    public function destroy(int $id)
    {
        $mahasiswa = $this->service->findMahasiswa($id);
        $this->service->deleteMahasiswa($mahasiswa);

        // Kembali ke halaman sebelumnya; bila halaman jadi kosong, mundur satu halaman
        $page    = request()->query('page', 1);
        $filters = request()->except('page');

        // Redirect ke halaman yang sama; controller akan otomatis mundur jika kosong
        return redirect()->back()->with('success', "Akun {$mahasiswa->nama} berhasil dihapus.");
    }

    /**
     * Reset kata sandi mahasiswa
     */
    public function resetPassword(int $id)
    {
        $mahasiswa  = $this->service->findMahasiswa($id);
        $newPassword = $this->service->resetPassword($mahasiswa);

        return back()->with([
            'success'              => "Kata sandi untuk {$mahasiswa->nama} berhasil direset dan telah dikirim ke email {$mahasiswa->email}.",
            'reset_password_value' => $newPassword,
            'reset_user_email'     => $mahasiswa->email,
        ]);
    }
}

