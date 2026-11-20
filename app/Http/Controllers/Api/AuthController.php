<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'device_name' => 'required'
        ]);

        // 2. Cek User di Database
        $user = Pengguna::where('email', $request->email)->first();

        // 3. Verifikasi Keberadaan User & Password
        if (!$user || !Hash::check($request->password, $user->password_hash)) {
            return response()->json([
                'status' => false,
                'message' => 'Email atau password salah.'
            ], 401);
        }

        // 4. Proteksi Khusus Mobile: Hanya Role 3 (Mahasiswa) yang Boleh Akses
        if ((int)$user->role_id !== 3) {
            return response()->json([
                'status' => false,
                'message' => 'Akses ditolak. Aplikasi mobile ini khusus untuk Mahasiswa.'
            ], 403);
        }

        // 5. Cek Status Keaktifan Akun
        if (!$user->aktif) {
            return response()->json([
                'status' => false,
                'message' => 'Akun Anda tidak aktif. Silakan hubungi admin.'
            ], 403);
        }

        // 6. Buat Bearer Token Baru
        $token = $user->createToken($request->device_name)->plainTextToken;

        // 7. Return Response JSON ke Flutter
        return response()->json([
            'status' => true,
            'message' => 'Login berhasil',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'nama' => $user->nama,
                'email' => $user->email,
                'nim' => $user->nim,
                'no_hp' => $user->no_hp,
                'foto_profil' => $user->foto_profil,
                'foto_ktm' => $user->foto_ktm,
                'prodi_id' => $user->prodi_id,
                'program_studi' => $user->prodi?->nama,
                'role_id' => $user->role_id,
            ]
        ], 200);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status' => true,
            'message' => 'Berhasil logout'
        ], 200);
    }

    /**
     * Update foto KTM mahasiswa yang sudah login.
     * POST /api/update-foto-ktm  (auth:sanctum)
     * Body: multipart/form-data  field: foto_ktm (file)
     */
    public function updateFotoKtm(Request $request)
    {
        $request->validate([
            'foto_ktm' => 'required|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        /** @var \App\Models\Pengguna $user */
        $user = $request->user();

        $targetDir = public_path('images/foto_ktm');
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        // Hapus foto lama jika ada
        if ($user->foto_ktm) {
            $oldPath = $targetDir . '/' . $user->foto_ktm;
            if (file_exists($oldPath)) {
                @unlink($oldPath);
            }
        }

        $file    = $request->file('foto_ktm');
        $ext     = $file->getClientOriginalExtension() ?: 'jpg';
        $newName = $user->id . '_' . time() . '.' . $ext;
        $file->move($targetDir, $newName);

        DB::table('pengguna')
            ->where('id', $user->id)
            ->update(['foto_ktm' => $newName, 'updated_at' => now()]);

        return response()->json([
            'status'    => true,
            'message'   => 'Foto KTM berhasil diperbarui',
            'foto_ktm'  => $newName,
        ], 200);
    }
}