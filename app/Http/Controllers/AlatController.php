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
        $query = Alat::query();

        // Fitur Pencarian berdasarkan nama alat atau deskripsi
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('nama_alat', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
        }

        // Filter Kategori
        if ($request->has('kategori') && $request->kategori != '') {
            $query->where('kategori_id', $request->kategori);
        }

        $alats = $query->latest()->paginate(10)->withQueryString();
        
        // Mengambil kategori yang aktif saja untuk dropdown filter
        $kategoris = Kategori::where('aktif', true)->get();

        // Menghitung Statistik (menggunakan total count karena belum ada kolom status)
        $stats = (object) [
            'total_aset'     => Alat::count(),
            'tersedia'       => Alat::count(), 
            'tidak_tersedia' => 0,
            'perbaikan'      => 0,
        ];

        return view('admin_ukm.manajemen_inventaris', compact('alats', 'stats', 'kategoris'));
    }

    // 2. Menampilkan Form Tambah Barang
    public function create()
    {
        // Mengambil kategori aktif untuk ditampilkan di form tambah barang
        $kategoris = Kategori::where('aktif', true)->get();
        return view('admin_ukm.form_tambah_barang', compact('kategoris'));
    }

    // 3. Menyimpan Data Barang Baru dari Form (CREATE)
    public function store(Request $request)
    {
        try {
            $request->validate([
                'nama_barang' => 'required|string|max:255',
                'kategori_id' => 'required',
                'deskripsi'   => 'nullable|string',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            dd($e->errors());
        }

        try {
            // Menyimpan data sesuai kolom yang ada di database tabel alat
            Alat::create([
                'nama_alat'   => $request->nama_barang,
                'deskripsi'   => $request->deskripsi,
                'kategori_id' => $request->kategori_id,
            ]);
        } catch (\Exception $e) {
            dd($e->getMessage());
        }

        return redirect()->route('manajemen_inventaris')->with('success', 'Barang inventaris berhasil ditambahkan!');
    }

    // 4. Menghapus Data Barang (DELETE)
    public function destroy($id)
    {
        $alat = Alat::findOrFail($id);
        $alat->delete();

        return redirect()->route('manajemen_inventaris')->with('success', 'Barang inventaris berhasil dihapus!');
    }
}