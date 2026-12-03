<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class KatalogController extends Controller
{
    public function kategori()
    {
        $data = DB::table('kategori')
            ->where('aktif', true)
            ->orderBy('id')
            ->get(['id', 'nama', 'deskripsi']);

        return response()->json(['data' => $data]);
    }

    private function baseQuery()
    {
        $hasBiaya = Schema::hasColumn('alat', 'biaya_pinjam');
        $hasFoto = Schema::hasColumn('alat', 'foto');
        $hasKode = Schema::hasColumn('alat', 'kode_aset');
        $hasStatus = Schema::hasColumn('alat', 'status');

        return DB::table('alat')
            ->join('ukm', 'ukm.id', '=', 'alat.ukm_id')
            ->leftJoin('kategori', 'kategori.id', '=', 'alat.kategori_id')
            ->where('alat.aktif', true)
            ->where('ukm.aktif', true)
            ->select(
                'alat.id',
                'alat.nama_alat',
                'alat.deskripsi',
                $hasFoto ? 'alat.foto' : DB::raw('null as foto'),
                $hasKode ? 'alat.kode_aset' : DB::raw('null as kode_aset'),
                $hasStatus ? 'alat.status' : DB::raw("'tersedia' as status"),
                $hasBiaya ? 'alat.biaya_pinjam' : DB::raw('0 as biaya_pinjam'),
                'alat.kategori_id',
                'kategori.nama as kategori',
                'alat.ukm_id',
                'ukm.nama_ukm as ukm',
                'ukm.lokasi as ukm_lokasi'
            );
    }

    private function mapAlatRow(object $row, Request $request): object
    {
        $row->biaya_pinjam = (float) ($row->biaya_pinjam ?? 0);
        $row->image_url = null;

        if (!empty($row->foto)) {
            $raw = ltrim(str_replace('\\', '/', trim((string) $row->foto)), '/');
            if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://')) {
                $row->image_url = $raw;
            } else {
                if (str_starts_with($raw, 'storage/')) {
                    $raw = substr($raw, strlen('storage/'));
                }
                $disk = Storage::disk('public');
                $resolved = null;
                if ($disk->exists($raw)) {
                    $resolved = $raw;
                } elseif (!str_starts_with($raw, 'alat/') && $disk->exists('alat/' . $raw)) {
                    $resolved = 'alat/' . $raw;
                }
                if ($resolved) {
                    $row->foto = $resolved;
                    $row->image_url = rtrim($request->getSchemeAndHttpHost(), '/') . '/api/media/' . $resolved;
                }
            }
        }

        return $row;
    }

    public function alat(Request $request)
    {
        $q = $this->baseQuery();

        if ($request->filled('kategori_id')) {
            $q->where('alat.kategori_id', (int) $request->kategori_id);
        }
        if ($request->filled('ukm_id')) {
            $q->where('alat.ukm_id', (int) $request->ukm_id);
        }
        if ($request->filled('q')) {
            $q->where('alat.nama_alat', 'ilike', '%' . $request->q . '%');
        }

        $rows = $q->orderBy('alat.nama_alat')
            ->get()
            ->map(fn ($row) => $this->mapAlatRow($row, $request))
            ->values();

        return response()->json(['data' => $rows]);
    }

    public function detail(Request $request, $id)
    {
        $row = $this->baseQuery()->where('alat.id', (int) $id)->first();
        if (!$row) {
            return response()->json(['message' => 'Alat tidak ditemukan'], 404);
        }
        return response()->json(['data' => $this->mapAlatRow($row, $request)]);
    }
}
