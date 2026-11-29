<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotifikasiController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        $rows = DB::table('notifikasi')
            ->where('pengguna_id', $userId)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(50)
            ->get([
                'id',
                'judul',
                'pesan',
                'tipe',
                'peminjaman_id',
                'dibaca',
                'created_at',
            ]);

        $unreadCount = DB::table('notifikasi')
            ->where('pengguna_id', $userId)
            ->where('dibaca', false)
            ->count();

        return response()->json([
            'data'         => $rows,
            'unread_count' => $unreadCount,
        ]);
    }

    public function markRead(Request $request, $id)
    {
        $userId = $request->user()->id;

        DB::table('notifikasi')
            ->where('id', (int) $id)
            ->where('pengguna_id', $userId)
            ->update(['dibaca' => true]);

        $unreadCount = DB::table('notifikasi')
            ->where('pengguna_id', $userId)
            ->where('dibaca', false)
            ->count();

        return response()->json([
            'message'      => 'Notifikasi ditandai sudah dibaca',
            'unread_count' => $unreadCount,
        ]);
    }

    public function markAllRead(Request $request)
    {
        $userId = $request->user()->id;

        DB::table('notifikasi')
            ->where('pengguna_id', $userId)
            ->where('dibaca', false)
            ->update(['dibaca' => true]);

        return response()->json([
            'message'      => 'Semua notifikasi ditandai sudah dibaca',
            'unread_count' => 0,
        ]);
    }
}
