<?php

namespace App\Services;

use App\Mail\SecurityAlertMail;
use App\Models\Pengguna;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class PengaturanAkunService
{
    /**
     * Dapatkan perkiraan nama kota/negara berdasarkan IP.
     */
    public function resolveLocation(?string $ip): string
    {
        if (empty($ip) || in_array($ip, ['127.0.0.1', '::1']) || str_starts_with($ip, '192.168.') || str_starts_with($ip, '10.')) {
            return 'Jaringan Lokal / Localhost';
        }

        try {
            $response = Http::timeout(3)->get("http://ip-api.com/json/{$ip}?fields=status,city,regionName,country");
            if ($response->successful()) {
                $data = $response->json();
                if (($data['status'] ?? '') === 'success') {
                    $parts = array_filter([$data['city'] ?? null, $data['regionName'] ?? null, $data['country'] ?? null]);
                    return implode(', ', $parts) ?: 'Lokasi Tidak Diketahui';
                }
            }
        } catch (\Throwable $e) {
            Log::warning("Gagal melacak geolokasi IP {$ip}: " . $e->getMessage());
        }

        return 'Lokasi Tidak Diketahui';
    }

    /**
     * Update profil (username/nama & email) akun pengguna login.
     */
    public function updateProfil(Pengguna $user, array $data, ?string $ip = null, ?string $userAgent = null): Pengguna
    {
        $nama = $data['username'] ?? $data['nama'] ?? $user->nama;
        $emailBaru = $data['email'] ?? $user->email;
        $emailLama = $user->email;
        $isEmailChanged = strtolower(trim($emailLama)) !== strtolower(trim($emailBaru));

        // Jangan izinkan perubahan role_id atau aktif dari form ini
        $user->nama = $nama;
        $user->email = $emailBaru;
        $user->save();

        if ($isEmailChanged && !empty($emailLama)) {
            $location = $this->resolveLocation($ip);
            $time = now()->translatedFormat('d F Y, H:i') . ' WIB';

            // Kirim notifikasi keamanan hanya ke email lama tanpa mencantumkan email baru
            try {
                Mail::to($emailLama)->send(new SecurityAlertMail(
                    user: $user,
                    changeType: 'email',
                    time: $time,
                    ipAddress: $ip,
                    location: $location,
                    device: $userAgent
                ));
            } catch (\Throwable $e) {
                Log::error("Gagal mengirim notifikasi perubahan email ke email lama {$emailLama}: " . $e->getMessage());
            }
        }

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
    public function updatePassword(Pengguna $user, string $passwordBaru, ?string $ip = null, ?string $userAgent = null): Pengguna
    {
        $user->password_hash = Hash::make($passwordBaru);
        $user->save();

        if (!empty($user->email)) {
            $location = $this->resolveLocation($ip);
            $time = now()->translatedFormat('d F Y, H:i') . ' WIB';

            try {
                Mail::to($user->email)->send(new SecurityAlertMail(
                    user: $user,
                    changeType: 'password',
                    time: $time,
                    ipAddress: $ip,
                    location: $location,
                    device: $userAgent
                ));
            } catch (\Throwable $e) {
                Log::error("Gagal mengirim notifikasi keamanan ganti password ke {$user->email}: " . $e->getMessage());
            }
        }

        return $user;
    }
}


