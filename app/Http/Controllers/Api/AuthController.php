<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    private function formatUserPayload(Pengguna $user, Request $request): array
    {
        $user->loadMissing('prodi');
        $host = rtrim($request->getSchemeAndHttpHost(), '/');
        $diskPath = $user->resolveFotoProfilDiskPath();
        $fotoProfilUrl = $diskPath
            ? $host . '/api/media/' . $diskPath
            : ($user->foto_profil && (str_starts_with($user->foto_profil, 'http://') || str_starts_with($user->foto_profil, 'https://'))
                ? $user->foto_profil
                : null);

        $fotoKtmUrl = null;
        if (!empty($user->foto_ktm)) {
            if (str_starts_with($user->foto_ktm, 'http://') || str_starts_with($user->foto_ktm, 'https://')) {
                $fotoKtmUrl = $user->foto_ktm;
            } else {
                $fotoKtmUrl = $host . '/api/media/foto_ktm/' . basename($user->foto_ktm);
            }
        }

        return [
            'id'              => $user->id,
            'nama'            => $user->nama,
            'email'           => $user->email,
            'nim'             => $user->nim,
            'no_hp'           => $user->no_hp,
            'foto_profil'     => $diskPath ?? $user->foto_profil,
            'foto_profil_url' => $fotoProfilUrl,
            'foto_ktm'        => $user->foto_ktm,
            'foto_ktm_url'    => $fotoKtmUrl,
            'prodi_id'        => $user->prodi_id,
            'program_studi'   => $user->prodi?->nama,
            'role_id'         => $user->role_id,
        ];
    }

    public function me(Request $request)
    {
        /** @var \App\Models\Pengguna $user */
        $user = Pengguna::with('prodi')->findOrFail($request->user()->id);
        $payload = $this->formatUserPayload($user, $request);

        return response()->json(array_merge($payload, [
            'status' => true,
            'user'   => $payload,
        ]), 200);
    }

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
            'status'  => true,
            'message' => 'Login berhasil',
            'token'   => $token,
            'user'    => $this->formatUserPayload($user, $request),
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

    /**
     * Update foto profil pengguna (mahasiswa) yang sedang login.
     * POST /api/update-foto-profil (auth:sanctum)
     * Format nama file: {role_id}_{id_pengguna}_{timestamp}.{ext}
     * Disimpan di folder: storage/app/public/profil/
     */
    public function updateFotoProfil(Request $request)
    {
        $request->validate([
            'foto_profil' => 'required|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        /** @var \App\Models\Pengguna $user */
        $user = $request->user();

        // Hapus foto lama jika ada
        if ($user->foto_profil) {
            $oldPath = 'profil/' . $user->foto_profil;
            if (Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }
            if (Storage::disk('public')->exists($user->foto_profil)) {
                Storage::disk('public')->delete($user->foto_profil);
            }
        }

        $file       = $request->file('foto_profil');
        $ext        = $file->getClientOriginalExtension() ?: 'jpg';
        // Format: profil/{role_id}_{id_pengguna}_{timestamp}.ext
        $newName    = $user->role_id . '_' . $user->id . '_' . time() . '.' . $ext;
        $storedPath = 'profil/' . $newName;

        // Simpan file ke direktori storage/app/public/profil
        $file->storeAs('profil', $newName, 'public');

        DB::table('pengguna')
            ->where('id', $user->id)
            ->update([
                'foto_profil' => $storedPath,
                'updated_at'  => now(),
            ]);

        $host = rtrim($request->getSchemeAndHttpHost(), '/');

        return response()->json([
            'status'          => true,
            'message'         => 'Foto profil berhasil diperbarui',
            'foto_profil'     => $storedPath,
            'foto_profil_url' => $host . '/api/media/' . $storedPath,
        ], 200);
    }

    /**
     * Hapus foto profil pengguna yang sedang login.
     * DELETE /api/foto-profil (auth:sanctum)
     */
    public function deleteFotoProfil(Request $request)
    {
        /** @var \App\Models\Pengguna $user */
        $user = $request->user();

        if ($user->foto_profil) {
            $oldPath = 'profil/' . ltrim($user->foto_profil, '/');
            if (Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }
            if (Storage::disk('public')->exists($user->foto_profil)) {
                Storage::disk('public')->delete($user->foto_profil);
            }
        }

        DB::table('pengguna')
            ->where('id', $user->id)
            ->update([
                'foto_profil' => null,
                'updated_at'  => now(),
            ]);

        return response()->json([
            'status'  => true,
            'message' => 'Foto profil berhasil dihapus.',
        ], 200);
    }

    /**
     * Update kata sandi pengguna yang sedang login.
     * POST /api/update-password (auth:sanctum)
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'new_password'     => 'required|string|min:8',
        ]);

        /** @var \App\Models\Pengguna $user */
        $user = $request->user();

        if (!Hash::check($request->current_password, $user->password_hash)) {
            return response()->json([
                'status'  => false,
                'message' => 'Kata sandi saat ini tidak sesuai.',
            ], 422);
        }

        DB::table('pengguna')
            ->where('id', $user->id)
            ->update([
                'password_hash' => Hash::make($request->new_password),
                'updated_at'    => now(),
            ]);

        return response()->json([
            'status'  => true,
            'message' => 'Kata sandi berhasil diperbarui.',
        ], 200);
    }

    /**
     * Update data profil pengguna yang sedang login.
     * POST /api/update-profil (auth:sanctum)
     */
    public function updateProfil(Request $request)
    {
        /** @var \App\Models\Pengguna $user */
        $user = $request->user();

        $validated = $request->validate([
            'nama'     => 'sometimes|required|string|max:255',
            'no_hp'    => 'sometimes|nullable|string|max:20',
            'email'    => 'sometimes|required|email|unique:pengguna,email,' . $user->id,
            'prodi_id' => 'sometimes|nullable|integer|exists:prodi,id',
        ]);

        if (!empty($validated)) {
            $validated['updated_at'] = now();
            DB::table('pengguna')
                ->where('id', $user->id)
                ->update($validated);
        }

        $freshUser = Pengguna::with('prodi')->find($user->id);

        return response()->json([
            'status'  => true,
            'message' => 'Profil berhasil diperbarui.',
            'user'    => $this->formatUserPayload($freshUser, $request),
        ], 200);
    }

    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $email = strtolower(trim($request->input('email')));
        $user = Pengguna::where('email', $email)
            ->where('aktif', true)
            ->first();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Email tidak ditemukan atau akun tidak aktif.',
            ], 404);
        }

        $newPassword = Str::random(10);

        try {
            $html = '<div style="font-family:Arial,sans-serif;max-width:420px;margin:auto;padding:24px;border:1px solid #e5e7eb;border-radius:12px">'
                  . '<h2 style="color:#0b4f9c;margin:0 0 12px">INVENTA</h2>'
                  . '<p>Halo ' . e($user->nama) . ',</p>'
                  . '<p>Berikut adalah kata sandi baru Anda untuk masuk ke aplikasi INVENTA:</p>'
                  . '<p style="font-size:24px;font-weight:bold;letter-spacing:2px;margin:16px 0">' . e($newPassword) . '</p>'
                  . '<p style="color:#dc2626;font-size:13px;font-weight:bold">Jangan bagikan kata sandi baru Anda kepada siapa pun, termasuk admin INVENTA.</p>'
                  . '<p style="color:#6b7280;font-size:13px">Segera ubah kata sandi Anda setelah berhasil masuk.</p>'
                  . '</div>';

            Mail::html($html, fn ($m) => $m->to($email)->subject('Reset Kata Sandi INVENTA'));
        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal mengirim email reset password.',
            ], 500);
        }

        $user->password_hash = Hash::make($newPassword);
        $user->save();

        return response()->json([
            'status' => true,
            'message' => 'Password baru telah dikirim ke email Anda.',
        ], 200);
    }
}