<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Kategori;
use App\Models\Ukm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardAdminUkmController extends Controller
{
    /**
     * Halaman Utama Antrian Approval Peminjaman & Pengambilan Barang
     */
    public function index(Request $request)
    {
        $adminId = Auth::id();
        $ukm = Ukm::where('admin_id', $adminId)->first();

        $query = Peminjaman::with(['user', 'alat.kategori', 'ukm']);

        // Scope to admin's UKM if associated
        if ($ukm) {
            $query->where('ukm_id', $ukm->id);
        }

        // Pencarian berdasarkan nama peminjam, NIM, nama alat, atau kode peminjaman
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($qu) use ($search) {
                    $qu->where('nama', 'ilike', "%{$search}%")
                       ->orWhere('nim', 'ilike', "%{$search}%");
                })->orWhereHas('alat', function ($qa) use ($search) {
                    $qa->where('nama_alat', 'ilike', "%{$search}%");
                });

                if (is_numeric($search)) {
                    $q->orWhere('id', $search);
                }
            });
        }

        // Filter tab status
        $currentFilter = $request->query('filter', '');
        if ($currentFilter !== '') {
            switch ($currentFilter) {
                case 'approval':
                case 'sewa':
                    $query->whereIn('status', ['menunggu', 'pending', 'menunggu_approval']);
                    break;
                case 'pengambilan':
                    $query->whereIn('status', ['menunggu_pengambilan', 'disetujui']);
                    break;
                case 'dipinjam':
                case 'sedang_dipinjam':
                    $query->whereIn('status', ['sudah_diambil', 'dipinjam']);
                    break;
                case 'pengembalian':
                    $query->whereIn('status', ['menunggu_pengembalian', 'pengembalian']);
                    break;
                case 'selesai':
                case 'dikembalikan':
                    $query->whereIn('status', ['sudah_dikembalikan', 'selesai']);
                    break;
                case 'terlambat':
                    $query->whereIn('status', ['sudah_diambil', 'dipinjam'])
                          ->where('tanggal_kembali', '<', now()->toDateString());
                    break;
            }
        }

        // Filter kategori alat
        if ($request->filled('kategori')) {
            $query->whereHas('alat', function ($q) use ($request) {
                $q->where('kategori_id', $request->kategori);
            });
        }

        $peminjamans = $query->orderBy('created_at', 'desc')
                             ->orderBy('id', 'desc')
                             ->paginate(10)
                             ->withQueryString();

        // Hitung statistik dashboard
        $baseQuery = Peminjaman::query();
        if ($ukm) {
            $baseQuery->where('ukm_id', $ukm->id);
        }

        $stats = (object) [
            'approval_peminjaman'   => (clone $baseQuery)->whereIn('status', ['menunggu', 'pending', 'menunggu_approval'])->count(),
            'menunggu_pengambilan' => (clone $baseQuery)->whereIn('status', ['menunggu_pengambilan', 'disetujui'])->count(),
            'sudah_diambil'        => (clone $baseQuery)->whereIn('status', ['sudah_diambil', 'dipinjam'])->count(),
            'sedang_dipinjam'      => (clone $baseQuery)->whereIn('status', ['sudah_diambil', 'dipinjam'])->count(),
            'menunggu_pengembalian'=> (clone $baseQuery)->whereIn('status', ['menunggu_pengembalian', 'pengembalian'])->count(),
            'sudah_dikembalikan'   => (clone $baseQuery)->whereIn('status', ['sudah_dikembalikan', 'selesai'])->count(),
            'terlambat'            => (clone $baseQuery)->whereIn('status', ['sudah_diambil', 'dipinjam'])
                                                        ->where('tanggal_kembali', '<', now()->toDateString())
                                                        ->count(),
            'total_antrian'        => (clone $baseQuery)->count(),
        ];

        $kategoris = Kategori::all();

        return view('admin_ukm.dashboard_admin_ukm', compact('peminjamans', 'stats', 'kategoris', 'ukm', 'currentFilter'));
    }

    private function findOwnedPeminjamanOrFail($id): Peminjaman
    {
        $ukm = Ukm::where('admin_id', Auth::id())->first();

        return Peminjaman::with(['alat', 'ukm', 'user'])
            ->when($ukm, fn ($q) => $q->where('ukm_id', $ukm->id))
            ->findOrFail($id);
    }

    /**
     * Admin menyetujui pengajuan peminjaman
     * Mengubah status menjadi 'menunggu_pengambilan' dan mencatat tanggal_disetujui
     */
    public function setuju(Request $request, $id)
    {
        $peminjaman = $this->findOwnedPeminjamanOrFail($id);

        $totalBiaya = $peminjaman->effectiveTotalBiaya();
        $peminjaman->status = 'menunggu_pengambilan';
        $peminjaman->tanggal_disetujui = now();
        if (\Illuminate\Support\Facades\Schema::hasColumn('peminjaman', 'total_biaya')) {
            $peminjaman->total_biaya = $totalBiaya;
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn('peminjaman', 'status_pembayaran')) {
            $peminjaman->status_pembayaran = $peminjaman->effectiveStatusPembayaran();
        }
        $peminjaman->save();

        // Buat notifikasi untuk peminjam
        if ($peminjaman->pengguna_id) {
            $infoBiaya = $totalBiaya > 0
                ? ' Harap lunasi biaya sewa sebesar Rp ' . number_format($totalBiaya, 0, ',', '.') . ' saat pengambilan barang.'
                : '';
            DB::table('notifikasi')->insert([
                'pengguna_id'   => $peminjaman->pengguna_id,
                'judul'         => 'Pengajuan disetujui',
                'pesan'         => 'Pengajuan peminjaman untuk ' . ($peminjaman->alat->nama_alat ?? 'alat') . ' telah disetujui. Silakan mengambil barang di sekretariat UKM.' . $infoBiaya,
                'tipe'          => 'pengajuan_disetujui',
                'peminjaman_id' => $peminjaman->id,
                'dibaca'        => false,
                'created_at'    => now(),
            ]);
        }

        return redirect()->back()->with('success', 'Pengajuan berhasil disetujui. Barang telah dipindahkan ke daftar Pengambilan Barang dan menunggu diambil oleh peminjam.');
    }

    /**
     * Admin mengonfirmasi pembayaran biaya sewa sebelum barang dapat diambil
     */
    public function konfirmasiBiaya(Request $request, $id)
    {
        $peminjaman = $this->findOwnedPeminjamanOrFail($id);
        $totalBiaya = $peminjaman->effectiveTotalBiaya();

        if (\Illuminate\Support\Facades\Schema::hasColumn('peminjaman', 'total_biaya')) {
            $peminjaman->total_biaya = $totalBiaya;
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn('peminjaman', 'status_pembayaran')) {
            $peminjaman->status_pembayaran = $totalBiaya > 0 ? 'lunas' : 'gratis';
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn('peminjaman', 'tanggal_bayar')) {
            $peminjaman->tanggal_bayar = now();
        }
        $peminjaman->save();

        if ($peminjaman->pengguna_id && $totalBiaya > 0) {
            DB::table('notifikasi')->insert([
                'pengguna_id'   => $peminjaman->pengguna_id,
                'judul'         => 'Pembayaran sewa dikonfirmasi',
                'pesan'         => 'Pembayaran biaya sewa ' . ($peminjaman->alat->nama_alat ?? 'alat')
                                   . ' sebesar Rp ' . number_format($totalBiaya, 0, ',', '.')
                                   . ' telah dikonfirmasi lunas oleh Admin UKM.',
                'tipe'          => 'pembayaran_dikonfirmasi',
                'peminjaman_id' => $peminjaman->id,
                'dibaca'        => false,
                'created_at'    => now(),
            ]);
        }

        return redirect()->back()->with('success', 'Pembayaran biaya sewa berhasil dikonfirmasi lunas! Tombol Konfirmasi Pengambilan kini telah aktif.');
    }

    /**
     * Admin mengonfirmasi pengambilan barang fisik
     * Mengubah status menjadi 'sudah_diambil' dan mencatat tanggal_diambil & catatan_admin
     */
    public function konfirmasiPengambilan(Request $request, $id)
    {
        $request->validate([
            'tanggal_diambil' => 'nullable|date',
            'catatan_admin'   => 'nullable|string|max:500',
        ]);

        $peminjaman = $this->findOwnedPeminjamanOrFail($id);

        if ($peminjaman->isPengambilanLocked()) {
            return redirect()->back()->with('error', 'Pengambilan barang masih terkunci! Konfirmasi pelunasan biaya sewa terlebih dahulu sebelum menyerahkan barang kepada peminjam.');
        }

        $peminjaman->status = 'sudah_diambil';
        $peminjaman->tanggal_diambil = $request->filled('tanggal_diambil') ? $request->tanggal_diambil : now();
        if ($request->filled('catatan_admin')) {
            $peminjaman->catatan_admin = $request->catatan_admin;
        }
        $peminjaman->save();

        // Buat notifikasi untuk peminjam
        if ($peminjaman->pengguna_id) {
            DB::table('notifikasi')->insert([
                'pengguna_id'   => $peminjaman->pengguna_id,
                'judul'         => 'Barang sudah diambil',
                'pesan'         => 'Penyerahan barang ' . ($peminjaman->alat->nama_alat ?? 'alat') . ' telah dikonfirmasi oleh Admin UKM. Selamat menggunakan dan jaga barang dengan baik.',
                'tipe'          => 'barang_diambil',
                'peminjaman_id' => $peminjaman->id,
                'dibaca'        => false,
                'created_at'    => now(),
            ]);
        }

        return redirect()->back()->with('success', 'Pengambilan barang berhasil dikonfirmasi! Status peminjaman otomatis berpindah ke daftar Sedang Dipinjam.');
    }

    /**
     * Admin mengonfirmasi pengembalian barang fisik
     */
    public function konfirmasiPengembalian(Request $request, $id)
    {
        $request->validate([
            'denda'         => 'nullable|numeric|min:0',
            'catatan_admin' => 'nullable|string|max:500',
        ]);

        $peminjaman = $this->findOwnedPeminjamanOrFail($id);

        $peminjaman->status = 'sudah_dikembalikan';
        $peminjaman->status_pengembalian = true;
        $peminjaman->tanggal_dikembalikan = now();
        if ($request->filled('denda')) {
            $peminjaman->denda = (float) $request->denda;
        }
        if ($request->filled('catatan_admin')) {
            $peminjaman->catatan_admin = $request->catatan_admin;
        }
        $peminjaman->save();

        if ($peminjaman->pengguna_id) {
            DB::table('notifikasi')->insert([
                'pengguna_id'   => $peminjaman->pengguna_id,
                'judul'         => 'Barang sudah dikembalikan',
                'pesan'         => 'Pengembalian barang ' . ($peminjaman->alat->nama_alat ?? 'alat') . ' telah dikonfirmasi dan diverifikasi oleh Admin UKM. Peminjaman telah selesai.',
                'tipe'          => 'barang_dikembalikan',
                'peminjaman_id' => $peminjaman->id,
                'dibaca'        => false,
                'created_at'    => now(),
            ]);
        }

        return redirect()->back()->with('success', 'Pengembalian barang berhasil dikonfirmasi. Status peminjaman telah Selesai.');
    }

    /**
     * Admin menolak bukti pengembalian barang beserta alasan
     * Mengembalikan status ke 'sudah_diambil' agar mahasiswa dapat mengunggah ulang bukti yang valid
     */
    public function tolakPengembalian(Request $request, $id)
    {
        $request->validate([
            'alasan' => 'required|string|max:500',
        ], [
            'alasan.required' => 'Alasan penolakan pengembalian wajib diisi.',
        ]);

        $peminjaman = $this->findOwnedPeminjamanOrFail($id);

        $peminjaman->status = 'sudah_diambil';
        $peminjaman->catatan_admin = $request->alasan;
        $peminjaman->save();

        if ($peminjaman->pengguna_id) {
            DB::table('notifikasi')->insert([
                'pengguna_id'   => $peminjaman->pengguna_id,
                'judul'         => 'Bukti pengembalian ditolak',
                'pesan'         => 'Pengembalian barang ' . ($peminjaman->alat->nama_alat ?? 'alat') . ' ditolak oleh Admin UKM. Alasan: ' . $request->alasan,
                'tipe'          => 'pengembalian_ditolak',
                'peminjaman_id' => $peminjaman->id,
                'dibaca'        => false,
                'created_at'    => now(),
            ]);
        }

        return redirect()->back()->with('success', 'Bukti pengembalian ditolak. Mahasiswa telah diberitahu untuk mengunggah ulang bukti pengembalian.');
    }

    /**
     * Admin menolak pengajuan peminjaman
     */
    public function tolak(Request $request, $id)
    {
        $peminjaman = $this->findOwnedPeminjamanOrFail($id);

        $peminjaman->status = 'ditolak';
        if ($request->filled('alasan')) {
            $peminjaman->catatan_admin = $request->alasan;
        }
        $peminjaman->save();

        if ($peminjaman->pengguna_id) {
            $pesan = 'Pengajuan peminjaman untuk ' . ($peminjaman->alat->nama_alat ?? 'alat') . ' ditolak oleh admin.';
            if ($request->filled('alasan')) {
                $pesan .= ' Catatan alasan: ' . $request->alasan;
            }

            DB::table('notifikasi')->insert([
                'pengguna_id'   => $peminjaman->pengguna_id,
                'judul'         => 'Pengajuan ditolak',
                'pesan'         => $pesan,
                'tipe'          => 'pengajuan_ditolak',
                'peminjaman_id' => $peminjaman->id,
                'dibaca'        => false,
                'created_at'    => now(),
            ]);
        }

        return redirect()->back()->with('success', 'Permohonan peminjaman berhasil ditolak.');
    }

    /**
     * Halaman Detail Peminjaman Aktif (resources/views/admin_ukm/peminjaman_aktif.blade.php)
     */
    public function detail(Request $request, $id = null)
    {
        $adminId = Auth::id();
        $ukm = Ukm::where('admin_id', $adminId)->first();

        $targetId = $id ?? $request->query('id');

        $query = Peminjaman::with(['user', 'alat.kategori', 'ukm']);

        if ($targetId) {
            $peminjaman = $query
                ->when($ukm, fn ($q) => $q->where('ukm_id', $ukm->id))
                ->find($targetId);
        } else {
            if ($ukm) {
                $peminjaman = $query->where('ukm_id', $ukm->id)->latest('id')->first();
            } else {
                $peminjaman = $query->latest('id')->first();
            }
        }

        if (!$peminjaman) {
            return redirect()->route('dashboard_admin_ukm')->with('error', 'Data peminjaman tidak ditemukan.');
        }

        return view('admin_ukm.peminjaman_aktif', compact('peminjaman', 'ukm'));
    }
}
