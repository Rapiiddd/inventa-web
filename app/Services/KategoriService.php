<?php

namespace App\Services;

use App\Models\Alat;
use App\Models\Kategori;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class KategoriService
{
    /**
     * Mengambil daftar kategori dengan paginasi 5 data per halaman,
     * filter search (ILIKE pada nama, deskripsi, atau alat.nama_alat lewat EXISTS),
     * diurutkan terbaru dulu (id desc), beserta alat dan jumlah unit (maks 2 query).
     */
    public function getPaginatedKategoris(array $filters): LengthAwarePaginator
    {
        $query = Kategori::query();

        if (!empty($filters['search'])) {
            $keyword = '%' . trim($filters['search']) . '%';
            $query->where(function ($q) use ($keyword) {
                $q->where('nama', 'ILIKE', $keyword)
                  ->orWhere('deskripsi', 'ILIKE', $keyword)
                  ->orWhereExists(function ($subQuery) use ($keyword) {
                      $subQuery->select(DB::raw(1))
                               ->from('alat')
                               ->whereColumn('alat.kategori_id', 'kategori.id')
                               ->where('alat.nama_alat', 'ILIKE', $keyword);
                  });
            });
        }

        if (isset($filters['status']) && $filters['status'] !== '') {
            $query->where('aktif', (bool) $filters['status']);
        }

        $query->orderBy('id', 'desc');

        $paginator = $query->paginate(5)->withQueryString();

        $this->attachAlatMetrics($paginator->items());

        return $paginator;
    }

    /**
     * Pasangkan data alat dan jumlah dengan maksimal dua query untuk seluruh item di halaman.
     */
    protected function attachAlatMetrics(array $kategoris): void
    {
        if (empty($kategoris)) {
            return;
        }

        $kategoriIds = array_map(fn($k) => $k->id, $kategoris);

        // Query 1: COUNT alat group by kategori_id
        $counts = DB::table('alat')
            ->select('kategori_id', DB::raw('COUNT(*) as total'))
            ->whereIn('kategori_id', $kategoriIds)
            ->groupBy('kategori_id')
            ->pluck('total', 'kategori_id')
            ->all();

        // Query 2: Nama-nama alat untuk kategori di halaman ini
        $alats = DB::table('alat')
            ->select('kategori_id', 'nama_alat')
            ->whereIn('kategori_id', $kategoriIds)
            ->orderBy('id', 'asc')
            ->get()
            ->groupBy('kategori_id');

        foreach ($kategoris as $kategori) {
            $kategori->jumlah_unit = (int) ($counts[$kategori->id] ?? 0);
            $kategori->alat_list = isset($alats[$kategori->id])
                ? $alats[$kategori->id]->pluck('nama_alat')->all()
                : [];
        }
    }

    public function createKategori(array $data): Kategori
    {
        return Kategori::create([
            'nama' => trim($data['nama']),
            'deskripsi' => isset($data['deskripsi']) ? trim($data['deskripsi']) : null,
            'aktif' => true,
        ]);
    }

    public function updateKategori(int $id, array $data): Kategori
    {
        $kategori = Kategori::findOrFail($id);
        $kategori->update([
            'nama' => trim($data['nama']),
            'deskripsi' => isset($data['deskripsi']) ? trim($data['deskripsi']) : null,
        ]);

        return $kategori;
    }

    /**
     * Toggle status kategori.
     * Jika dinonaktifkan: set semua alat.kategori_id = NULL dalam DB::transaction.
     * Jika diaktifkan: hanya ubah kategori.aktif = true.
     *
     * @return array [Kategori $kategori, int $detachedAlatCount]
     */
    public function toggleStatus(int $id): array
    {
        return DB::transaction(function () use ($id) {
            $kategori = Kategori::findOrFail($id);
            $newStatus = !$kategori->aktif;
            $detachedCount = 0;

            if (!$newStatus) {
                // Menonaktifkan kategori: hitung & set kategori_id pada alat menjadi NULL
                $detachedCount = Alat::where('kategori_id', $kategori->id)->count();
                Alat::where('kategori_id', $kategori->id)->update(['kategori_id' => null]);
            }

            $kategori->aktif = $newStatus;
            $kategori->save();

            return [$kategori, $detachedCount];
        });
    }
}

