<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Kategori;
use App\Models\Ukm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class AlatController extends Controller
{
    private function currentUkm(): ?Ukm
    {
        return Ukm::where('admin_id', Auth::id())->first();
    }

    private function findOwnedAlatOrFail($id, array $with = []): Alat
    {
        $ukm = $this->currentUkm();

        return Alat::with($with)
            ->when($ukm, fn ($q) => $q->where('ukm_id', $ukm->id))
            ->findOrFail($id);
    }

    // 1. Menampilkan Halaman Manajemen Inventaris (READ + Filter + Statistik)
    public function index(Request $request)
    {
        $ukm = $this->currentUkm();
        $query = Alat::with('kategori');

        if ($ukm) {
            $query->where('ukm_id', $ukm->id);
        }

        // Fitur Pencarian berdasarkan nama alat atau deskripsi
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_alat', 'ilike', "%{$search}%")
                  ->orWhere('deskripsi', 'ilike', "%{$search}%");
            });
        }

        // Filter Kategori
        if ($request->has('kategori') && $request->kategori != '') {
            $query->where('kategori_id', $request->kategori);
        }

        // Filter Status
        if ($request->filled('status')) {
            $st = strtolower($request->status);
            if ($st === 'tersedia') {
                $query->where('aktif', true);
            } elseif ($st === 'tidak_tersedia') {
                $query->where('aktif', false);
            } elseif (Schema::hasColumn('alat', 'status')) {
                $query->where('status', $st);
            }
        }

        $alats = $query->latest()->paginate(10)->withQueryString();
        
        // Mengambil kategori yang aktif saja untuk dropdown filter
        $kategoris = Kategori::where('aktif', true)->get();

        // Menghitung Statistik khusus UKM yang login
        $statsQuery = Alat::query();
        if ($ukm) {
            $statsQuery->where('ukm_id', $ukm->id);
        }

        $stats = (object) [
            'total_aset'     => (clone $statsQuery)->count(),
            'tersedia'       => (clone $statsQuery)->where('aktif', true)->count(),
            'tidak_tersedia' => (clone $statsQuery)->where('aktif', false)->count(),
            'perbaikan'      => 0,
        ];

        return view('admin_ukm.manajemen_inventaris', compact('alats', 'stats', 'kategoris'));
    }

    // 2. Menampilkan Form Tambah Barang
    public function create()
    {
        $kategoris = Kategori::where('aktif', true)->get();
        return view('admin_ukm.form_tambah_barang', compact('kategoris'));
    }

    // 3. Menyimpan Data Barang Baru dari Form (CREATE)
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang'  => 'required|string|max:255',
            'kategori_id'  => 'required|exists:kategori,id',
            'deskripsi'    => 'nullable|string',
            'biaya_pinjam' => 'nullable|numeric|min:0',
            'foto'         => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120',
        ]);

        $ukm = $this->currentUkm();

        $createData = [
            'ukm_id'       => $ukm?->id ?? auth()->user()->ukm->id ?? 1,
            'nama_alat'    => $request->nama_barang,
            'deskripsi'    => $request->deskripsi,
            'kategori_id'  => $request->kategori_id,
            'aktif'        => true,
        ];
        if (Schema::hasColumn('alat', 'status')) {
            $createData['status'] = 'tersedia';
        }
        if (Schema::hasColumn('alat', 'biaya_pinjam')) {
            $createData['biaya_pinjam'] = $request->filled('biaya_pinjam') ? (float) $request->biaya_pinjam : 0;
        }
        if ($request->hasFile('foto') && Schema::hasColumn('alat', 'foto')) {
            $createData['foto'] = $request->file('foto')->store('alat', 'public');
        }

        $alat = Alat::create($createData);

        if (Schema::hasColumn('alat', 'kode_aset') && empty($alat->kode_aset)) {
            $alat->update([
                'kode_aset' => 'AST-' . str_pad((string) $alat->id, 4, '0', STR_PAD_LEFT),
            ]);
        }

        return redirect()->route('manajemen_inventaris')->with('success', 'Barang inventaris berhasil ditambahkan!');
    }

    // 4. Menampilkan Halaman Detail Barang (SHOW)
    public function show($id)
    {
        $alat = $this->findOwnedAlatOrFail($id, ['ukm', 'kategori']);
        return view('admin_ukm.detail_barang', compact('alat'));
    }

    // 5. Menampilkan Form Edit Barang (EDIT)
    public function edit($id)
    {
        $alat = $this->findOwnedAlatOrFail($id);
        $kategoris = Kategori::where('aktif', true)->get();
        return view('admin_ukm.edit_barang', compact('alat', 'kategoris'));
    }

    // 6. Menyimpan Perubahan Edit Barang (UPDATE)
    public function update(Request $request, $id)
    {
        $alat = $this->findOwnedAlatOrFail($id);

        $request->validate([
            'nama_barang'  => 'required|string|max:255',
            'kategori_id'  => 'required|exists:kategori,id',
            'deskripsi'    => 'nullable|string',
            'biaya_pinjam' => 'nullable|numeric|min:0',
            'aktif'        => 'nullable|boolean',
            'foto'         => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120',
            'hapus_foto'   => 'nullable|boolean',
        ]);

        $data = [
            'nama_alat'    => $request->nama_barang,
            'kategori_id'  => $request->kategori_id,
            'deskripsi'    => $request->deskripsi,
        ];
        if (Schema::hasColumn('alat', 'biaya_pinjam')) {
            $data['biaya_pinjam'] = $request->filled('biaya_pinjam') ? (float) $request->biaya_pinjam : 0;
        }
        if ($request->has('aktif')) {
            $isAktif = (bool) $request->aktif;
            $data['aktif'] = $isAktif;
            if (Schema::hasColumn('alat', 'status')) {
                $data['status'] = $isAktif ? 'tersedia' : 'tidak_tersedia';
            }
        }
        if (Schema::hasColumn('alat', 'foto')) {
            if ($request->hasFile('foto')) {
                $oldFoto = $alat->resolveFotoDiskPath();
                if ($oldFoto && Storage::disk('public')->exists($oldFoto)) {
                    Storage::disk('public')->delete($oldFoto);
                }
                $data['foto'] = $request->file('foto')->store('alat', 'public');
            } elseif ($request->boolean('hapus_foto')) {
                $oldFoto = $alat->resolveFotoDiskPath();
                if ($oldFoto && Storage::disk('public')->exists($oldFoto)) {
                    Storage::disk('public')->delete($oldFoto);
                }
                $data['foto'] = null;
            }
        }

        $alat->update($data);

        return redirect()->route('manajemen_inventaris')->with('success', 'Data barang inventaris berhasil diperbarui!');
    }

    // 7. Menghapus Data Barang (DELETE)
    public function destroy($id)
    {
        $alat = $this->findOwnedAlatOrFail($id);
        $oldFoto = $alat->resolveFotoDiskPath();
        if ($oldFoto && Storage::disk('public')->exists($oldFoto)) {
            Storage::disk('public')->delete($oldFoto);
        }
        $alat->delete();

        return redirect()->route('manajemen_inventaris')->with('success', 'Barang inventaris berhasil dihapus!');
    }

    // 8. Cetak QR Code Satuan
    public function cetakQr($id)
    {
        $alat = $this->findOwnedAlatOrFail($id, ['ukm', 'kategori']);
        $daftarAlat = collect([$alat]);

        return view('admin_ukm.cetak_qr', compact('daftarAlat'));
    }

    // 9. Cetak QR Code Semua Alat (Massal)
    public function cetakSemuaQr()
    {
        $ukm = $this->currentUkm();
        $daftarAlat = Alat::with(['ukm', 'kategori'])
            ->when($ukm, fn ($q) => $q->where('ukm_id', $ukm->id))
            ->where('aktif', true)
            ->get();

        return view('admin_ukm.cetak_qr', compact('daftarAlat'));
    }
}