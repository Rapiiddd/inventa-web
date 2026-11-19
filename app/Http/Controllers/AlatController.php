<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlatController extends Controller
{
    // 1. Menampilkan Halaman Manajemen Inventaris (READ + Filter + Statistik)
    public function index(Request $request)
    {
        $query = Alat::with('kategori');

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

        $alats = $query->latest()->paginate(10)->withQueryString();
        
        // Mengambil kategori yang aktif saja untuk dropdown filter
        $kategoris = Kategori::where('aktif', true)->get();

        // Menghitung Statistik
        $stats = (object) [
            'total_aset'     => Alat::count(),
            'tersedia'       => Alat::where('aktif', true)->count(), 
            'tidak_tersedia' => Alat::where('aktif', false)->count(),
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
            'nama_barang' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategori,id',
            'deskripsi'   => 'nullable|string',
        ]);

        Alat::create([
            'ukm_id'      => auth()->user()->ukm->id ?? 1, // Fallback ke ukm_id 1 jika relasi belum diset
            'nama_alat'   => $request->nama_barang,
            'deskripsi'   => $request->deskripsi,
            'kategori_id' => $request->kategori_id,
            'aktif'       => true,
        ]);

        return redirect()->route('manajemen_inventaris')->with('success', 'Barang inventaris berhasil ditambahkan!');
    }

    // 4. Menampilkan Halaman Detail Barang (SHOW)
    public function show($id)
    {
        $alat = Alat::with(['ukm', 'kategori'])->findOrFail($id);
        return view('admin_ukm.detail_barang', compact('alat'));
    }

    // 5. Menampilkan Form Edit Barang (EDIT)
    public function edit($id)
    {
        $alat = Alat::findOrFail($id);
        $kategoris = Kategori::where('aktif', true)->get();
        return view('admin_ukm.edit_barang', compact('alat', 'kategoris'));
    }

    // 6. Menyimpan Perubahan Edit Barang (UPDATE)
    public function update(Request $request, $id)
    {
        $alat = Alat::findOrFail($id);

        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategori,id',
            'deskripsi'   => 'nullable|string',
        ]);

        $alat->update([
            'nama_alat'   => $request->nama_barang,
            'kategori_id' => $request->kategori_id,
            'deskripsi'   => $request->deskripsi,
        ]);

        return redirect()->route('manajemen_inventaris')->with('success', 'Data barang inventaris berhasil diperbarui!');
    }

    // 7. Menghapus Data Barang (DELETE)
    public function destroy($id)
    {
        $alat = Alat::findOrFail($id);
        $alat->delete();

        return redirect()->route('manajemen_inventaris')->with('success', 'Barang inventaris berhasil dihapus!');
    }

    // 8. Cetak QR Code Satuan
    public function cetakQr($id)
    {
        $alat = Alat::with(['ukm', 'kategori'])->findOrFail($id);
        $daftarAlat = collect([$alat]);

        return view('admin_ukm.cetak_qr', compact('daftarAlat'));
    }

    // 9. Cetak QR Code Semua Alat (Massal)
    public function cetakSemuaQr()
    {
        $daftarAlat = Alat::with(['ukm', 'kategori'])->where('aktif', true)->get();

        return view('admin_ukm.cetak_qr', compact('daftarAlat'));
    }
}