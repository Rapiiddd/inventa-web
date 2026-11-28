<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PeminjamanController extends Controller
{
    public function store(Request $request)
    {
        $d = $request->validate([
            'alat_id'         => 'required|integer',
            'jumlah'          => 'nullable|integer|min:1|max:50',
            'tanggal_pinjam'  => 'required|date|after_or_equal:today',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'keperluan'       => 'required|string|max:500',
        ]);

        $alat = DB::table('alat')
            ->join('ukm', 'ukm.id', '=', 'alat.ukm_id')
            ->where('alat.id', $d['alat_id'])
            ->where('alat.aktif', true)
            ->where('ukm.aktif', true)
            ->first(['alat.id', 'alat.nama_alat', 'alat.ukm_id', 'ukm.admin_id']);

        if (!$alat) {
            return response()->json(['message' => 'Alat tidak tersedia'], 404);
        }

        $user = $request->user();

        $id = DB::transaction(function () use ($d, $alat, $user) {
            $payload = [
                'ukm_id'          => $alat->ukm_id,
                'status'          => 'menunggu',
                'pengguna_id'     => $user->id,
                'alat_id'         => $alat->id,
                'jumlah'          => $d['jumlah'] ?? 1,
                'tanggal_pinjam'  => $d['tanggal_pinjam'],
                'tanggal_kembali' => $d['tanggal_kembali'],
                'keperluan'       => $d['keperluan'],
                'created_at'      => now(),
                'updated_at'      => now(),
            ];

            if (Schema::hasColumn('peminjaman', 'peminjam_id')) {
                $payload['peminjam_id'] = $user->id;
            }

            $id = DB::table('peminjaman')->insertGetId($payload);

            if ($alat->admin_id && DB::table('pengguna')->where('id', $alat->admin_id)->exists()) {
                DB::table('notifikasi')->insert([
                    'pengguna_id'   => $alat->admin_id,
                    'judul'         => 'Pengajuan peminjaman baru',
                    'pesan'         => $user->nama . ' mengajukan peminjaman ' . $alat->nama_alat
                                       . ' (' . $d['tanggal_pinjam'] . ' s/d ' . $d['tanggal_kembali'] . ')',
                    'tipe'          => 'pengajuan_baru',
                    'peminjaman_id' => $id,
                    'created_at'    => now(),
                ]);
            }
            return $id;
        });

        return response()->json(['message' => 'Pengajuan terkirim', 'id' => $id], 201);
    }

    public function kembali(Request $request, $id)
    {
        $row = DB::table('peminjaman')
            ->where('id', (int) $id)
            ->where('pengguna_id', $request->user()->id)
            ->first();

        if (!$row) {
            return response()->json(['message' => 'Peminjaman tidak ditemukan'], 404);
        }
        if ($row->status !== 'sudah_diambil') {
            return response()->json(['message' => 'Alat ini belum bisa diajukan pengembaliannya'], 422);
        }

        DB::table('peminjaman')->where('id', $row->id)->update([
            'status'     => 'menunggu_pengembalian',
            'updated_at' => now(),
        ]);

        $adminId = DB::table('ukm')->where('id', $row->ukm_id)->value('admin_id');
        if ($adminId && DB::table('pengguna')->where('id', $adminId)->exists() && Schema::hasTable('notifikasi')) {
            $nama = DB::table('alat')->where('id', $row->alat_id)->value('nama_alat');
            DB::table('notifikasi')->insert([
                'pengguna_id'   => $adminId,
                'judul'         => 'Pengajuan pengembalian',
                'pesan'         => $request->user()->nama . ' mengajukan pengembalian ' . $nama,
                'tipe'          => 'pengajuan_kembali',
                'peminjaman_id' => $row->id,
                'created_at'    => now(),
            ]);
        }

        return response()->json(['message' => 'Pengajuan pengembalian terkirim']);
    }
    public function index(Request $request)
    {
        $rows = DB::table('peminjaman')
            ->leftJoin('alat', 'alat.id', '=', 'peminjaman.alat_id')
            ->leftJoin('ukm', 'ukm.id', '=', 'peminjaman.ukm_id')
            ->where('peminjaman.pengguna_id', $request->user()->id)
            ->orderByDesc('peminjaman.id')
            ->get([
                'peminjaman.id', 'peminjaman.status', 'peminjaman.jumlah',
                'peminjaman.tanggal_pinjam', 'peminjaman.tanggal_kembali',
                'peminjaman.keperluan', 'peminjaman.created_at',
                'alat.nama_alat', 'ukm.nama_ukm as ukm',
            ]);

        return response()->json(['data' => $rows]);
    }

    public function batal(Request $request, $id)
    {
        $row = DB::table('peminjaman')
            ->where('id', (int) $id)
            ->where('pengguna_id', $request->user()->id)
            ->first();

        if (!$row) {
            return response()->json(['message' => 'Peminjaman tidak ditemukan'], 404);
        }

        $status = strtolower(trim((string) $row->status));
        if (!in_array($status, ['menunggu', 'pending', 'diajukan', 'menunggu_approval'], true)) {
            return response()->json([
                'message' => 'Peminjaman ini tidak dapat dibatalkan karena sudah diproses admin.',
            ], 422);
        }

        DB::table('peminjaman')->where('id', $row->id)->update([
            'status'     => 'dibatalkan',
            'updated_at' => now(),
        ]);

        return response()->json(['message' => 'Pengajuan peminjaman berhasil dibatalkan']);
    }
}