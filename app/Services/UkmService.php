<?php

namespace App\Services;

use App\Mail\UkmAdminChangedMail;
use App\Mail\UkmDeactivatedMail;
use App\Models\Pengguna;
use App\Models\Ukm;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class UkmService
{
    /**
     * Mengambil 4 kartu statistik ringkasan:
     * - UKM Aktif: jumlah UKM dengan aktif = true
     * - UKM Nonaktif: jumlah UKM dengan aktif = false
     * - Total Alat: 0 bila tabel belum ada
     * - Total UKM: semua UKM di tabel ukm
     */
    public function getSummaryStats(): object
    {
        $ukmStats = DB::table('ukm')
            ->selectRaw("
                COUNT(*) FILTER (WHERE aktif = true) as ukm_aktif,
                COUNT(*) FILTER (WHERE aktif = false) as ukm_nonaktif
            ")
            ->first();

        $totalUkm = DB::table('ukm')->count();

        $totalAlat = 0;
        if (Schema::hasTable('alat')) {
            $totalAlat = DB::table('alat')->count();
        }

        return (object) [
            'admin_ukm' => (int) ($ukmStats->ukm_aktif ?? 0),
            'mahasiswa' => (int) ($ukmStats->ukm_nonaktif ?? 0),
            'total_alat' => (int) $totalAlat,
            'total_ukm' => (int) $totalUkm,
        ];
    }

    /**
     * Mengambil daftar UKM dengan paginasi 5 data per halaman,
     * filter search, status_admin, status_ukm, dan pengurutan terbaru dulu.
     */
    public function getPaginatedUkms(array $filters): LengthAwarePaginator
    {
        $query = Ukm::query()
            ->leftJoin('pengguna', 'ukm.admin_id', '=', 'pengguna.id')
            ->select('ukm.*');

        // Search: nama_ukm, lokasi, email_ukm
        if (!empty($filters['search'])) {
            $keyword = '%' . trim($filters['search']) . '%';
            $query->where(function ($q) use ($keyword) {
                $q->where('ukm.nama_ukm', 'ILIKE', $keyword)
                  ->orWhere('ukm.lokasi', 'ILIKE', $keyword)
                  ->orWhere('ukm.email_ukm', 'ILIKE', $keyword);
            });
        }

        // Filter status_admin: semua | aktif | nonaktif | belum_ada
        if (!empty($filters['status_admin'])) {
            if ($filters['status_admin'] === 'aktif') {
                $query->whereNotNull('ukm.admin_id')
                      ->where('pengguna.aktif', true);
            } elseif ($filters['status_admin'] === 'nonaktif') {
                $query->whereNotNull('ukm.admin_id')
                      ->where('pengguna.aktif', false);
            } elseif ($filters['status_admin'] === 'belum_ada') {
                $query->whereNull('ukm.admin_id');
            }
        }

        // Filter status_ukm: semua | aktif | nonaktif
        if (!empty($filters['status_ukm'])) {
            if ($filters['status_ukm'] === 'aktif') {
                $query->where('ukm.aktif', true);
            } elseif ($filters['status_ukm'] === 'nonaktif') {
                $query->where('ukm.aktif', false);
            }
        }

        $query->with('admin')
              ->orderBy('ukm.created_at', 'desc')
              ->orderBy('ukm.id', 'desc');

        $paginator = $query->paginate(5)->withQueryString();

        // Agregat angka alat / pinjaman per halaman (satu query agregat)
        $this->attachMetricsForPage($paginator->items());

        return $paginator;
    }

    /**
     * Hitung agregat alat & pinjaman untuk koleksi UKM di halaman aktif tanpa N+1.
     */
    protected function attachMetricsForPage(array $ukmItems): void
    {
        if (empty($ukmItems)) {
            return;
        }

        $ukmIds = collect($ukmItems)->pluck('id')->filter()->all();

        // Cek ketersediaan tabel alat dan peminjaman
        $hasAlat = Schema::hasTable('alat');
        $hasPeminjaman = Schema::hasTable('peminjaman');

        $alatCounts = [];
        if ($hasAlat && !empty($ukmIds)) {
            // TODO: Sesuaikan dengan kolom ukm_id pada tabel alat jika tabel sudah ada
            $alatCounts = DB::table('alat')
                ->whereIn('ukm_id', $ukmIds)
                ->groupBy('ukm_id')
                ->selectRaw('ukm_id, COUNT(*) as total')
                ->pluck('total', 'ukm_id')
                ->all();
        }

        $peminjamanMetrics = [];
        if ($hasPeminjaman && !empty($ukmIds)) {
            // TODO: Sesuaikan dengan kolom status & ukm_id pada tabel peminjaman jika tabel sudah ada
            $peminjamanMetrics = DB::table('peminjaman')
                ->whereIn('ukm_id', $ukmIds)
                ->groupBy('ukm_id')
                ->selectRaw("
                    ukm_id,
                    COUNT(*) FILTER (WHERE status = 'aktif') as pinjaman_aktif,
                    COUNT(*) FILTER (WHERE status = 'menunggu_approval') as menunggu_approval,
                    COUNT(*) FILTER (WHERE status = 'belum_kembali') as belum_kembali
                ")
                ->get()
                ->keyBy('ukm_id')
                ->all();
        }

        foreach ($ukmItems as $ukm) {
            $ukm->total_alat = $alatCounts[$ukm->id] ?? 0;
            $metrics = $peminjamanMetrics[$ukm->id] ?? null;
            $ukm->pinjaman_aktif = $metrics->pinjaman_aktif ?? 0;
            $ukm->menunggu_approval = $metrics->menunggu_approval ?? 0;
            $ukm->belum_kembali = $metrics->belum_kembali ?? 0;
        }
    }

    /**
     * Mengambil daftar calon admin UKM untuk dropdown (role_id=2, tampil=true, aktif=true, belum dipakai UKM lain).
     * Jika $currentAdminId diberikan (misal saat edit), sertakan admin tersebut meskipun dipakai oleh UKM yang bersangkutan.
     */
    public function getAvailableAdmins(?int $currentAdminId = null): Collection
    {
        $usedAdminIds = Ukm::query()
            ->whereNotNull('admin_id')
            ->when($currentAdminId, fn ($q) => $q->where('admin_id', '!=', $currentAdminId))
            ->pluck('admin_id')
            ->toArray();

        return Pengguna::query()
            ->where('role_id', 2)
            ->where('tampil', true)
            ->where(function ($q) use ($currentAdminId) {
                $q->where('aktif', true);
                if ($currentAdminId) {
                    $q->orWhere('id', $currentAdminId);
                }
            })
            ->whereNotIn('id', $usedAdminIds)
            ->orderBy('nama', 'asc')
            ->get();
    }

    /**
     * Cari UKM berdasarkan ID atau 404.
     */
    public function findUkm(int $id): Ukm
    {
        return Ukm::with('admin')->findOrFail($id);
    }

    /**
     * Tambah UKM baru.
     */
    public function createUkm(array $data, $logoFile = null): Ukm
    {
        $logoPath = null;
        if ($logoFile && $logoFile->isValid()) {
            $logoPath = $logoFile->store('ukm', 'public');
        }

        return Ukm::create([
            'nama_ukm' => $data['nama_ukm'],
            'email_ukm' => $data['email_ukm'],
            'no_telepon' => $data['no_telepon'] ?? null,
            'lokasi' => $data['lokasi'] ?? null,
            'admin_id' => !empty($data['admin_id']) ? $data['admin_id'] : null,
            'logo' => $logoPath,
            'aktif' => true,
        ]);
    }

    /**
     * Ubah data UKM.
     */
    public function updateUkm(Ukm $ukm, array $data, $logoFile = null): Ukm
    {
        $oldAdminId = $ukm->admin_id;
        $oldAdmin = $oldAdminId ? $ukm->admin : null;
        $newAdminId = !empty($data['admin_id']) ? (int) $data['admin_id'] : null;

        $updateData = [
            'nama_ukm' => $data['nama_ukm'],
            'email_ukm' => $data['email_ukm'],
            'no_telepon' => $data['no_telepon'] ?? null,
            'lokasi' => $data['lokasi'] ?? null,
            'admin_id' => $newAdminId,
        ];

        if ($logoFile && $logoFile->isValid()) {
            if ($ukm->logo && Storage::disk('public')->exists($ukm->logo)) {
                Storage::disk('public')->delete($ukm->logo);
            }
            $updateData['logo'] = $logoFile->store('ukm', 'public');
        }

        $ukm->update($updateData);

        if ($oldAdmin && (int) $oldAdminId !== $newAdminId && !empty($oldAdmin->email)) {
            $newAdmin = $newAdminId ? Pengguna::find($newAdminId) : null;
            try {
                Mail::to($oldAdmin->email)->send(new UkmAdminChangedMail($ukm, $oldAdmin, $newAdmin));
            } catch (\Throwable $e) {
                Log::warning('Gagal mengirim email pergantian admin UKM: ' . $e->getMessage());
            }
        }

        return $ukm;
    }

    /**
     * Cek apakah UKM memiliki peminjaman aktif/belum kembali/menunggu approval.
     */
    public function hasActiveLoans(Ukm $ukm): bool
    {
        if (!Schema::hasTable('peminjaman')) {
            return false;
        }

        // TODO: Sesuaikan status peminjaman dengan kolom tabel peminjaman di database
        return DB::table('peminjaman')
            ->where('ukm_id', $ukm->id)
            ->whereIn('status', ['aktif', 'menunggu_approval', 'belum_kembali'])
            ->exists();
    }

    /**
     * Toggle status aktif/nonaktif UKM.
     * Mengembalikan array ['success' => bool, 'message' => string, 'new_status' => bool].
     */
    public function toggleStatus(Ukm $ukm): array
    {
        if ($ukm->aktif) {
            // Akan dinonaktifkan: periksa apakah ada peminjaman belum selesai
            if ($this->hasActiveLoans($ukm)) {
                return [
                    'success' => false,
                    'message' => 'UKM masih memiliki peminjaman yang belum selesai.',
                    'new_status' => true,
                ];
            }

            $ukm->aktif = false;
            $ukm->save();

            $admin = $ukm->admin;
            if ($admin && !empty($admin->email)) {
                try {
                    Mail::to($admin->email)->send(new UkmDeactivatedMail($ukm, $admin));
                } catch (\Throwable $e) {
                    Log::warning('Gagal mengirim email penonaktifan UKM: ' . $e->getMessage());
                }
            }

            return [
                'success' => true,
                'message' => "Status {$ukm->nama_ukm} berhasil dinonaktifkan.",
                'new_status' => false,
            ];
        }

        $ukm->aktif = true;
        $ukm->save();

        return [
            'success' => true,
            'message' => "Status {$ukm->nama_ukm} berhasil diaktifkan.",
            'new_status' => true,
        ];
    }
}

