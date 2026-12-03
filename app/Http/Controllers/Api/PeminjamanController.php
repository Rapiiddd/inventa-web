<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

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
            'lampiran'        => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $hasBiaya = Schema::hasColumn('alat', 'biaya_pinjam');
        $alatColumns = ['alat.id', 'alat.nama_alat', 'alat.ukm_id', 'ukm.admin_id'];
        if ($hasBiaya) {
            $alatColumns[] = 'alat.biaya_pinjam';
        }

        $alat = DB::table('alat')
            ->join('ukm', 'ukm.id', '=', 'alat.ukm_id')
            ->where('alat.id', $d['alat_id'])
            ->where('alat.aktif', true)
            ->where('ukm.aktif', true)
            ->first($alatColumns);

        if (!$alat) {
            return response()->json(['message' => 'Alat tidak tersedia'], 404);
        }

        $user = $request->user();

        // Blokir pengajuan baru jika mahasiswa masih punya peminjaman yang terlambat
        $today = now()->toDateString();
        $overdue = DB::table('peminjaman')
            ->leftJoin('alat', 'alat.id', '=', 'peminjaman.alat_id')
            ->where('peminjaman.pengguna_id', $user->id)
            ->where(function ($q) use ($today) {
                $q->whereIn('peminjaman.status', ['terlambat', 'belum_kembali', 'late', 'overdue'])
                  ->orWhere(function ($q2) use ($today) {
                      $q2->whereIn('peminjaman.status', ['sudah_diambil', 'dipinjam'])
                         ->whereDate('peminjaman.tanggal_kembali', '<', $today);
                  });
            })
            ->first(['peminjaman.id', 'alat.nama_alat']);

        if ($overdue) {
            $namaOverdue = $overdue->nama_alat ?? 'alat sebelumnya';
            return response()->json([
                'message' => "Pengajuan diblokir: Anda masih memiliki peminjaman yang terlambat ({$namaOverdue}). Kembalikan terlebih dahulu sebelum meminjam alat lain.",
            ], 422);
        }

        $lampiranPath = null;
        if ($request->hasFile('lampiran')) {
            $lampiranPath = $request->file('lampiran')->store('lampiran_peminjaman', 'public');
        }

        $biayaSatuan = (float) ($alat->biaya_pinjam ?? 0);
        $jumlah = (int) ($d['jumlah'] ?? 1);
        $totalBiaya = $biayaSatuan * $jumlah;
        $statusPembayaran = $totalBiaya > 0 ? 'belum_bayar' : 'gratis';

        $id = DB::transaction(function () use ($d, $alat, $user, $lampiranPath, $jumlah, $totalBiaya, $statusPembayaran) {
            $payload = [
                'ukm_id'          => $alat->ukm_id,
                'status'          => 'menunggu',
                'pengguna_id'     => $user->id,
                'alat_id'         => $alat->id,
                'jumlah'          => $jumlah,
                'tanggal_pinjam'  => $d['tanggal_pinjam'],
                'tanggal_kembali' => $d['tanggal_kembali'],
                'keperluan'       => $d['keperluan'],
                'created_at'      => now(),
                'updated_at'      => now(),
            ];

            if (Schema::hasColumn('peminjaman', 'peminjam_id')) {
                $payload['peminjam_id'] = $user->id;
            }
            if ($lampiranPath && Schema::hasColumn('peminjaman', 'lampiran')) {
                $payload['lampiran'] = $lampiranPath;
            }
            if (Schema::hasColumn('peminjaman', 'total_biaya')) {
                $payload['total_biaya'] = $totalBiaya;
            }
            if (Schema::hasColumn('peminjaman', 'status_pembayaran')) {
                $payload['status_pembayaran'] = $statusPembayaran;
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

        return response()->json([
            'message'           => 'Pengajuan terkirim',
            'id'                => $id,
            'biaya_pinjam'      => $biayaSatuan,
            'total_biaya'       => $totalBiaya,
            'status_pembayaran' => $statusPembayaran,
        ], 201);
    }

    private function hitungJarakMeter(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
            * sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadius * $c;
    }

    public function kembali(Request $request, $id)
    {
        $d = $request->validate([
            'foto_bukti' => 'required|image|mimes:jpeg,jpg,png|max:2048',
            'latitude'   => 'required|numeric|between:-90,90',
            'longitude'  => 'required|numeric|between:-180,180',
            'kondisi'    => 'nullable|string|in:baik,rusak_ringan,rusak_berat',
            'catatan'    => 'nullable|string|max:500',
        ], [
            'foto_bukti.required' => 'Foto bukti pengembalian wajib diunggah.',
            'latitude.required'   => 'Koordinat GPS wajib dikirim.',
            'longitude.required'  => 'Koordinat GPS wajib dikirim.',
        ]);

        $row = DB::table('peminjaman')
            ->where('id', (int) $id)
            ->where('pengguna_id', $request->user()->id)
            ->first();

        if (!$row) {
            return response()->json(['message' => 'Peminjaman tidak ditemukan'], 404);
        }
        if (!in_array(strtolower((string) $row->status), ['sudah_diambil', 'dipinjam', 'terlambat', 'belum_kembali'], true)) {
            return response()->json(['message' => 'Alat ini belum bisa diajukan pengembaliannya'], 422);
        }

        $targetLat = (float) config('inventa.pengembalian_lat', -7.0521);
        $targetLng = (float) config('inventa.pengembalian_lng', 110.4356);
        $maxRadius = (int) config('inventa.pengembalian_radius_meter', 200);

        $jarak = $this->hitungJarakMeter(
            (float) $d['latitude'],
            (float) $d['longitude'],
            $targetLat,
            $targetLng
        );

        if ($jarak > $maxRadius) {
            $jarakBulat = (int) round($jarak);
            return response()->json([
                'message' => "Lokasi Anda berada di luar area Sekretariat UKM (jarak {$jarakBulat} m, maksimal {$maxRadius} m).",
            ], 422);
        }

        // Simpan foto bukti & metadata berdasarkan ID peminjaman tanpa mengubah struktur DB
        $file = $request->file('foto_bukti');
        Storage::disk('public')->put(
            'pengembalian/bukti_' . $row->id . '.jpg',
            file_get_contents($file->getRealPath())
        );

        $meta = [
            'kondisi'      => $d['kondisi'] ?? 'baik',
            'catatan'      => $d['catatan'] ?? '',
            'latitude'     => (float) $d['latitude'],
            'longitude'    => (float) $d['longitude'],
            'jarak_meter'  => (int) round($jarak),
            'submitted_at' => now()->toIso8601String(),
        ];
        Storage::disk('public')->put(
            'pengembalian/meta_' . $row->id . '.json',
            json_encode($meta, JSON_PRETTY_PRINT)
        );

        DB::table('peminjaman')->where('id', $row->id)->update([
            'status'        => 'menunggu_pengembalian',
            'catatan_admin' => null,
            'updated_at'    => now(),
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
        $hasBiaya = Schema::hasColumn('alat', 'biaya_pinjam');
        $hasFotoAlat = Schema::hasColumn('alat', 'foto');
        $hasDenda = Schema::hasColumn('peminjaman', 'denda');
        $hasLampiran = Schema::hasColumn('peminjaman', 'lampiran');
        $hasTotalBiaya = Schema::hasColumn('peminjaman', 'total_biaya');
        $hasStatusBayar = Schema::hasColumn('peminjaman', 'status_pembayaran');
        $hasTanggalBayar = Schema::hasColumn('peminjaman', 'tanggal_bayar');

        $rows = DB::table('peminjaman')
            ->leftJoin('alat', 'alat.id', '=', 'peminjaman.alat_id')
            ->leftJoin('ukm', 'ukm.id', '=', 'peminjaman.ukm_id')
            ->where('peminjaman.pengguna_id', $request->user()->id)
            ->orderByDesc('peminjaman.id')
            ->get([
                'peminjaman.id', 'peminjaman.alat_id', 'peminjaman.status', 'peminjaman.jumlah',
                'peminjaman.tanggal_pinjam', 'peminjaman.tanggal_kembali',
                'peminjaman.keperluan', 'peminjaman.catatan_admin',
                $hasDenda ? 'peminjaman.denda' : DB::raw('0 as denda'),
                $hasLampiran ? 'peminjaman.lampiran' : DB::raw('null as lampiran'),
                $hasTotalBiaya ? 'peminjaman.total_biaya as saved_total_biaya' : DB::raw('null as saved_total_biaya'),
                $hasStatusBayar ? 'peminjaman.status_pembayaran' : DB::raw('null as status_pembayaran'),
                $hasTanggalBayar ? 'peminjaman.tanggal_bayar' : DB::raw('null as tanggal_bayar'),
                'peminjaman.created_at',
                'alat.nama_alat',
                $hasFotoAlat ? 'alat.foto as foto_alat' : DB::raw('null as foto_alat'),
                $hasBiaya ? 'alat.biaya_pinjam' : DB::raw('0 as biaya_pinjam'),
                'ukm.nama_ukm as ukm',
            ]);

        $host = rtrim($request->getSchemeAndHttpHost(), '/');
        $disk = Storage::disk('public');
        $today = \Carbon\Carbon::today();

        foreach ($rows as $row) {
            $jumlah = max(1, (int) ($row->jumlah ?? 1));
            $biayaAlat = (float) ($row->biaya_pinjam ?? 0);
            $savedTotal = $row->saved_total_biaya !== null ? (float) $row->saved_total_biaya : null;

            $row->biaya_pinjam = $biayaAlat;
            $row->total_biaya = ($savedTotal !== null && $savedTotal > 0)
                ? $savedTotal
                : ($biayaAlat * $jumlah);
            unset($row->saved_total_biaya);

            if ($row->total_biaya <= 0) {
                $row->status_pembayaran = 'gratis';
            } else {
                $stBayar = strtolower(trim((string) ($row->status_pembayaran ?? '')));
                $row->status_pembayaran = ($stBayar === 'lunas') ? 'lunas' : 'belum_bayar';
            }

            $row->image_url = null;
            if (!empty($row->foto_alat)) {
                $rawFoto = ltrim(str_replace('\\', '/', trim((string) $row->foto_alat)), '/');
                if (str_starts_with($rawFoto, 'http://') || str_starts_with($rawFoto, 'https://')) {
                    $row->image_url = $rawFoto;
                } else {
                    if (str_starts_with($rawFoto, 'storage/')) {
                        $rawFoto = substr($rawFoto, strlen('storage/'));
                    }
                    $resolvedFoto = null;
                    if ($disk->exists($rawFoto)) {
                        $resolvedFoto = $rawFoto;
                    } elseif (!str_starts_with($rawFoto, 'alat/') && $disk->exists('alat/' . $rawFoto)) {
                        $resolvedFoto = 'alat/' . $rawFoto;
                    }
                    if ($resolvedFoto) {
                        $row->foto_alat = $resolvedFoto;
                        $row->image_url = $host . '/api/media/' . $resolvedFoto;
                    }
                }
            }

            $statusLower = strtolower((string) $row->status);
            $row->hari_terlambat = 0;

            if ($row->tanggal_kembali) {
                $batas = \Carbon\Carbon::parse($row->tanggal_kembali)->startOfDay();
                if ($today->gt($batas) && in_array($statusLower, ['sudah_diambil', 'dipinjam', 'terlambat', 'belum_kembali'], true)) {
                    $row->hari_terlambat = (int) $batas->diffInDays($today);
                    if (in_array($statusLower, ['sudah_diambil', 'dipinjam'], true)) {
                        $row->status = 'terlambat';
                    }
                }
            }
        }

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