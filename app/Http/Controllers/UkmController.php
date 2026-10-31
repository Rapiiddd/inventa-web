<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUkmRequest;
use App\Http\Requests\UpdateUkmRequest;
use App\Services\UkmService;
use Illuminate\Http\Request;

class UkmController extends Controller
{
    protected UkmService $service;

    public function __construct(UkmService $service)
    {
        $this->service = $service;
    }

    /**
     * Halaman index daftar UKM
     */
    public function index(Request $request)
    {
        $stats = $this->service->getSummaryStats();

        $filters = [
            'search' => $request->query('search'),
            'status_admin' => $request->query('status_admin'),
            'status_ukm' => $request->query('status_ukm'),
        ];

        $ukms = $this->service->getPaginatedUkms($filters);

        return view('admin_apk.ukm_masterdata.ukm_masterdata', compact('stats', 'ukms', 'filters'));
    }

    /**
     * Halaman form tambah UKM
     */
    public function create()
    {
        $admins = $this->service->getAvailableAdmins();

        return view('admin_apk.ukm_masterdata.form_ukm', [
            'isEdit' => false,
            'ukm' => null,
            'admins' => $admins,
        ]);
    }

    /**
     * Simpan UKM baru
     */
    public function store(StoreUkmRequest $request)
    {
        $this->service->createUkm(
            $request->validated(),
            $request->file('logo')
        );

        return redirect()->route('ukm.create')->with('success', 'Data UKM berhasil ditambahkan.');
    }

    /**
     * Halaman form ubah UKM
     */
    public function edit(int $id)
    {
        $ukm = $this->service->findUkm($id);
        $admins = $this->service->getAvailableAdmins($ukm->admin_id);

        return view('admin_apk.ukm_masterdata.form_ukm', [
            'isEdit' => true,
            'ukm' => $ukm,
            'admins' => $admins,
        ]);
    }

    /**
     * Perbarui data UKM
     */
    public function update(UpdateUkmRequest $request, int $id)
    {
        $ukm = $this->service->findUkm($id);

        $this->service->updateUkm(
            $ukm,
            $request->validated(),
            $request->file('logo')
        );

        return redirect()->route('ukm.index')->with('success', 'Data UKM berhasil diperbarui.');
    }

    /**
     * Toggle status aktif/nonaktif UKM
     */
    public function toggleStatus(int $id)
    {
        $ukm = $this->service->findUkm($id);
        $result = $this->service->toggleStatus($ukm);

        if (!$result['success']) {
            return back()->with('error', $result['message']);
        }

        return back()->with('success', $result['message']);
    }
}

