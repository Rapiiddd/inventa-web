<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Kategori;
use Illuminate\Http\Request;

class DashboardAdminUkmController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with(['user', 'alat']);

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nim', 'like', "%{$search}%");
            })->orWhereHas('alat', function($q) use ($search) {
                $q->where('nama_alat', 'like', "%{$search}%");
            });
        }

        if ($request->has('filter')) {
            if ($request->filter == 'sewa') {
                $query->where('status', 'pending');
            } elseif ($request->filter == 'pengembalian') {
                $query->where('status', 'pengembalian');
            } elseif ($request->filter == 'terlambat') {
                $query->where('status', 'terlambat');
            }
        }

        if ($request->has('kategori') && $request->kategori != '') {
            $query->whereHas('alat', function($q) use ($request) {
                $q->where('kategori_id', $request->kategori);
            });
        }

        $peminjamans = $query->paginate(10)->withQueryString();

        $stats = (object) [
            'approval_peminjaman'   => Peminjaman::where('status', 'pending')->count(),
            'sedang_dipinjam'       => Peminjaman::where('status', 'dipinjam')->count(),
            'approval_pengembalian' => Peminjaman::where('status', 'pengembalian')->count(),
            'terlambat'             => Peminjaman::where('status', 'terlambat')->count(),
            'total_antrian'         => Peminjaman::count(),
        ];

        $kategoris = Kategori::all();

        return view('admin_ukm.dashboard_admin_ukm', compact('peminjamans', 'stats', 'kategoris'));
    }

    public function setuju($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->status = 'dipinjam';
        $peminjaman->save();

        return redirect()->back()->with('success', 'Pengajuan berhasil disetujui.');
    }

    public function tolak($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->status = 'ditolak';
        $peminjaman->save();

        return redirect()->back()->with('success', 'Permohonan berhasil ditolak.');
    }
}