<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

/**
 * Halaman Riwayat Peminjaman (Admin Aplikasi).
 * Menampilkan seluruh peminjaman lintas UKM beserta statistik, pencarian,
 * filter status, dan filter rentang tanggal.
 */
class RiwayatPeminjamanController extends Controller
{
    /** Grup filter => daftar nilai kolom `status` yang dicakup. */
    public const GRUP_STATUS = [
        'pengajuan'    => ['pending', 'menunggu', 'menunggu_approval'],
        'disetujui'    => ['disetujui', 'menunggu_pengambilan', 'dipinjam', 'sudah_diambil'],
        'pengembalian' => ['pengembalian', 'menunggu_pengembalian', 'dikembalikan', 'sudah_dikembalikan', 'selesai'],
        'terlambat'    => ['terlambat'],
        'ditolak'      => ['ditolak'],
    ];

    public const LABEL_GRUP = [
        'pengajuan'    => 'Pengajuan',
        'disetujui'    => 'Disetujui',
        'pengembalian' => 'Pengembalian',
        'terlambat'    => 'Terlambat',
        'ditolak'      => 'Penolakan',
    ];

    public function index(Request $request)
    {
        $grup   = $request->query('status');
        $search = trim((string) $request->query('search', ''));
        $dari   = $request->query('dari');
        $sampai = $request->query('sampai');

        if (!array_key_exists((string) $grup, self::GRUP_STATUS)) {
            $grup = null;
        }

        $query = Peminjaman::with(['pengguna', 'alat.ukm', 'alat.kategori'])->latest('created_at')->latest('id');

        if ($grup) {
            $query->whereIn('status', self::GRUP_STATUS[$grup]);
        }

        if ($search !== '') {
            $idAngka = ltrim(preg_replace('/\D/', '', $search), '0');
            $query->where(function ($q) use ($search, $idAngka) {
                $q->whereHas('pengguna', function ($u) use ($search) {
                    $u->where('nama', 'like', "%{$search}%")->orWhere('nim', 'like', "%{$search}%");
                })->orWhereHas('alat', function ($a) use ($search) {
                    $a->where('nama_alat', 'like', "%{$search}%")
                      ->when(Schema::hasColumn('alat', 'kode_aset'), fn ($q2) => $q2->orWhere('kode_aset', 'like', "%{$search}%"))
                      ->orWhereHas('kategori', fn ($k) => $k->where('nama', 'like', "%{$search}%"))
                      ->orWhereHas('ukm', fn ($k) => $k->where('nama_ukm', 'like', "%{$search}%"));
                });
                if ($idAngka !== '') {
                    $q->orWhere('id', (int) $idAngka);
                }
            });
        }

        if ($this->validDate($dari)) {
            $query->whereDate('created_at', '>=', $dari);
        }
        if ($this->validDate($sampai)) {
            $query->whereDate('created_at', '<=', $sampai);
        }

        $riwayat = $query->paginate(10)->withQueryString();

        // Statistik & jumlah per grup (satu query).
        $perStatus = Peminjaman::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
        $hitung = fn (array $statuses) => (int) collect($statuses)->sum(fn ($s) => $perStatus[$s] ?? 0);

        $jumlahGrup = [];
        foreach (self::GRUP_STATUS as $key => $statuses) {
            $jumlahGrup[$key] = $hitung($statuses);
        }

        $stats = (object) [
            'total'        => (int) $perStatus->sum(),
            'disetujui'    => $jumlahGrup['disetujui'],
            'pending'      => $jumlahGrup['pengajuan'],
            'belum_kembali' => $hitung(['dipinjam', 'sudah_diambil', 'menunggu_pengembalian', 'terlambat']),
        ];

        return view('admin_apk.riwayat_peminjaman', [
            'riwayat'    => $riwayat,
            'stats'      => $stats,
            'jumlahGrup' => $jumlahGrup,
            'labelGrup'  => self::LABEL_GRUP,
            'grup'       => $grup,
            'search'     => $search,
            'dari'       => $this->validDate($dari) ? $dari : '',
            'sampai'     => $this->validDate($sampai) ? $sampai : '',
        ]);
    }

    private function validDate($value): bool
    {
        return is_string($value) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) && strtotime($value) !== false;
    }
}
