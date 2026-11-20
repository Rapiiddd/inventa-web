<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKategoriRequest;
use App\Http\Requests\UpdateKategoriRequest;
use App\Models\Kategori;
use App\Services\KategoriService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KategoriController extends Controller
{
    protected KategoriService $kategoriService;

    public function __construct(KategoriService $kategoriService)
    {
        $this->kategoriService = $kategoriService;
    }

    public function index(Request $request): View
    {
        $search = $request->input('search', $request->input('q', ''));
        $status = $request->input('status', '');
        $kategoris = $this->kategoriService->getPaginatedKategoris([
            'search' => $search,
            'status' => $status,
        ]);

        return view('admin_apk.kategori.kategori', compact('kategoris', 'search', 'status'));
    }

    public function create(): View
    {
        return view('admin_apk.kategori.form_kategori', [
            'isEdit' => false,
            'kategori' => new Kategori(),
        ]);
    }

    public function store(StoreKategoriRequest $request): RedirectResponse
    {
        $this->kategoriService->createKategori($request->validated());

        return redirect()->route('kategori.create')
            ->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $kategori = Kategori::findOrFail($id);

        return view('admin_apk.kategori.form_kategori', [
            'isEdit' => true,
            'kategori' => $kategori,
        ]);
    }

    public function update(UpdateKategoriRequest $request, int $id): RedirectResponse
    {
        $this->kategoriService->updateKategori($id, $request->validated());

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function toggleStatus(Request $request, int $id): RedirectResponse
    {
        try {
            [$kategori, $detachedCount] = $this->kategoriService->toggleStatus($id);

            if ($kategori->aktif) {
                $message = "Kategori \"{$kategori->nama}\" berhasil diaktifkan kembali.";
            } else {
                $message = "Kategori \"{$kategori->nama}\" berhasil dinonaktifkan. {$detachedCount} alat telah dilepas dari kategori ini.";
            }

            return back()->with('success', $message);
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal memperbarui status kategori: ' . $e->getMessage());
        }
    }
}

