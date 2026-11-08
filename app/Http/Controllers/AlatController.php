<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Kategori; // Jangan lupa import model Kategori jika ada
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlatController extends Controller
{
    // 1. Menampilkan Halaman Manajemen Inventaris (READ + Filter + Statistik)
    public function index(Request $request)
    {
        $query = Alat::query();

        // Fitur Pencarian
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('nama_alat', 'like', "%{$search}%")
                  ->orWhere('kode_aset', 'like', "%{$search}%");
        }

        // Filter Status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Filter Kategori
        if ($request->has('kategori') && $request->kategori != '') {
            $query->where('kategori_id', $request->kategori);
        }

        $alats = $query->latest()->paginate(10)->withQueryString();
        $kategoris = Kategori::all(); // Ambil data kategori untuk dropdown filter

        // Menghitung Statistik untuk 4 Kotak Atas
        $stats = (object) [
            'total_aset'     => Alat::count(),
            'tersedia'       => Alat::where('status', 'tersedia')->count(),
            'tidak_tersedia' => Alat::where('status', 'tidak_tersedia')->count(),
            'perbaikan'      => Alat::where('status', 'perbaikan')->count(),
        ];

        return view('admin_ukm.manajemen_inventaris', compact('alats', 'stats', 'kategoris'));
    }

    // 2. Menampilkan Form Tambah Barang
    public function create()
    {
        $kategoris = Kategori::all();
        return view('admin_ukm.form_tambah_barang', compact('kategoris'));
    }

    // 3. Menyimpan Data Barang Baru dari Form (CREATE)
   public function store(Request $request)
    {
        // Tangkap semua error validasi jika ada yang gagal
        try {
            $request->validate([
                'nama_barang'  => 'required|string|max:255',
                'kategori_id'  => 'required',
                'foto'         => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
                'biaya_pinjam' => 'nullable|numeric|min:0'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Tampilkan error validasi apa yang gagal di layar
            dd($e->errors());
        }

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('inventaris', 'public');
        }

        $kodeAset = 'DKM-ALT-' . rand(100, 999);
        $ukmId = auth()->user()->ukm_id ?? 1;

        try {
           Alat::create([
            'kode_aset'    => $kodeAset,
            'nama_alat'    => $request->nama_barang,
            'deskripsi'    => $request->deskripsi,
            'foto'         => $fotoPath,
            'kategori_id'  => $request->kategori_id,
            'biaya_pinjam' => $request->biaya_pinjam ?? 0,
            'status'       => 'tersedia',
            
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

        // Hapus file foto fisik jika ada di storage
        if ($alat->foto && Storage::disk('public')->exists($alat->foto)) {
            Storage::disk('public')->delete($alat->foto);
        }

        $alat->delete();

        return redirect()->route('manajemen_inventaris')->with('success', 'Barang inventaris berhasil dihapus!');
    }
}