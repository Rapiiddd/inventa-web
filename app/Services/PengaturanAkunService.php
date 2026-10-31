<?php

namespace App\Services;

use App\Models\Pengguna;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class PengaturanAkunService
{
    /**
     * Update profil (username/nama & email) akun pengguna login.
     */
    public function updateProfil(Pengguna $user, array $data): Pengguna
    {
        $nama = $data['username'] ?? $data['nama'] ?? $user->nama;
        $email = $data['email'] ?? $user->email;

        // Jangan izinkan perubahan role_id atau aktif dari form ini
        $user->nama = $nama;
        $user->email = $email;
        $user->save();

        return $user;
    }

    /**
     * Upload foto profil baru dan hapus foto lama.
     */
    public function updateFoto(Pengguna $user, UploadedFile $file): Pengguna
    {
        // Hapus foto lama jika ada
        if ($user->foto_profil && Storage::disk('public')->exists($user->foto_profil)) {
            Storage::disk('public')->delete($user->foto_profil);
        }

        // Simpan foto baru di direktori profil pada disk public
        $path = $file->store('profil', 'public');
        $user->foto_profil = $path;
        $user->save();

        return $user;
    }

    /**
     * Update password akun pengguna login.
     */
    public function updatePassword(Pengguna $user, string $passwordBaru): Pengguna
    {
        $user->password_hash = Hash::make($passwordBaru);
        $user->save();

        return $user;
    }
}

