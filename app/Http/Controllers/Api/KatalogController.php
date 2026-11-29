<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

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

        return DB::table('alat')
            ->join('ukm', 'ukm.id', '=', 'alat.ukm_id')
            ->leftJoin('kategori', 'kategori.id', '=', 'alat.kategori_id')
            ->where('alat.aktif', true)
            ->where('ukm.aktif', true)
            ->select(
                'alat.id',
                'alat.nama_alat',
                'alat.deskripsi',
                $hasBiaya ? 'alat.biaya_pinjam' : DB::raw('0 as biaya_pinjam'),
                'alat.kategori_id',
                'kategori.nama as kategori',
                'alat.ukm_id',
                'ukm.nama_ukm as ukm',
                'ukm.lokasi as ukm_lokasi'
            );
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

        return response()->json(['data' => $q->orderBy('alat.nama_alat')->get()]);
    }

    public function detail($id)
    {
        $row = $this->baseQuery()->where('alat.id', (int) $id)->first();
        if (!$row) {
            return response()->json(['message' => 'Alat tidak ditemukan'], 404);
        }
        return response()->json(['data' => $row]);
    }
}