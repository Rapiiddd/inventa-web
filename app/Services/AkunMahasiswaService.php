<?php

namespace App\Services;

use App\Mail\AccountActivatedMail;
use App\Mail\AccountDeactivatedMail;
use App\Mail\ResetPasswordMail;
use App\Mail\SecurityAlertMail;
use App\Models\Pengguna;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AkunMahasiswaService
{
    /**
     * Mendapatkan statistik ringkasan 3 kartu: total, aktif, nonaktif.
     * Menggunakan satu query agregat COUNT(*) FILTER hanya untuk role_id = 3 AND tampil = true.
     */
    public function getSummaryStats(): object
    {
        $stats = DB::table('pengguna')
            ->selectRaw("
                COUNT(*) FILTER (WHERE role_id = 3 AND tampil = true) as total,
                COUNT(*) FILTER (WHERE role_id = 3 AND tampil = true AND aktif = true) as aktif,
                COUNT(*) FILTER (WHERE role_id = 3 AND tampil = true AND aktif = false) as nonaktif
            ")
            ->first();

        return (object) [
            'total'   => (int) ($stats->total ?? 0),
            'aktif'   => (int) ($stats->aktif ?? 0),
            'nonaktif' => (int) ($stats->nonaktif ?? 0),
        ];
    }

    /**
     * Mengambil daftar akun mahasiswa (role_id = 3, tampil = true)
     * dengan paginasi 5 data per halaman dan query string filter/search/sort.
     */
    public function getPaginatedMahasiswa(array $filters): LengthAwarePaginator
    {
        $query = Pengguna::where('role_id', Pengguna::ROLE_MAHASISWA)
            ->where('tampil', true);

        // Search: nama, nim, email
        if (!empty($filters['search'])) {
            $keyword = '%' . trim($filters['search']) . '%';
            $query->where(function ($q) use ($keyword) {
                $q->where('nama', 'ILIKE', $keyword)
                  ->orWhere('nim', 'ILIKE', $keyword)
                  ->orWhere('email', 'ILIKE', $keyword);
            });
        }

        // Status filter: semua | aktif | nonaktif
        if (!empty($filters['status'])) {
            if ($filters['status'] === 'aktif') {
                $query->where('aktif', true);
            } elseif ($filters['status'] === 'nonaktif') {
                $query->where('aktif', false);
            }
        }

        // Sort: terbaru (default) | terlama | nama_asc | nama_desc
        $sort = $filters['sort'] ?? 'terbaru';
        switch ($sort) {
            case 'terlama':
                $query->orderBy('created_at', 'asc')->orderBy('id', 'asc');
                break;
            case 'nama_asc':
                $query->orderBy('nama', 'asc')->orderBy('id', 'asc');
                break;
            case 'nama_desc':
                $query->orderBy('nama', 'desc')->orderBy('id', 'desc');
                break;
            case 'terbaru':
            default:
                $query->orderBy('created_at', 'desc')->orderBy('id', 'desc');
                break;
        }

        return $query->paginate(5)->withQueryString();
    }

    /**
     * Cari mahasiswa berdasarkan ID. Gagal jika role_id != 3 atau tampil = false.
     */
    public function findMahasiswa(int $id): Pengguna
    {
        return Pengguna::where('role_id', Pengguna::ROLE_MAHASISWA)
            ->where('tampil', true)
            ->findOrFail($id);
    }

    /**
     * Membuat akun mahasiswa baru.
     */
    public function createMahasiswa(array $data, $fotoProfil = null): Pengguna
    {
        $fotoPath = null;
        if ($fotoProfil && $fotoProfil->isValid()) {
            $fotoPath = $fotoProfil->store('profil', 'public');
        }

        return Pengguna::create([
            'nama'          => $data['nama'],
            'nim'           => !empty($data['nim']) ? $data['nim'] : null,
            'email'         => $data['email'],
            'password_hash' => Hash::make($data['password']),
            'no_hp'         => $data['no_hp'] ?? null,
            'foto_profil'   => $fotoPath,
            'aktif'         => true,
            'role_id'       => Pengguna::ROLE_MAHASISWA,
            'tampil'        => true,
        ]);
    }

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
     * Memperbarui akun mahasiswa.
     */
    public function updateMahasiswa(Pengguna $mhs, array $data, $fotoProfil = null, ?string $ip = null, ?string $userAgent = null): Pengguna
    {
        $emailLama = $mhs->email;
        $emailBaru = $data['email'] ?? $emailLama;
        $isEmailChanged = !empty($emailLama) && strtolower(trim($emailLama)) !== strtolower(trim($emailBaru));

        $updateData = [
            'nama'  => $data['nama'],
            'nim'   => !empty($data['nim']) ? $data['nim'] : null,
            'email' => $data['email'],
            'no_hp' => $data['no_hp'] ?? null,
        ];

        $isPasswordChanged = !empty($data['password']);
        if ($isPasswordChanged) {
            $updateData['password_hash'] = Hash::make($data['password']);
        }

        if ($fotoProfil && $fotoProfil->isValid()) {
            if ($mhs->foto_profil && Storage::disk('public')->exists($mhs->foto_profil)) {
                Storage::disk('public')->delete($mhs->foto_profil);
            }
            $updateData['foto_profil'] = $fotoProfil->store('profil', 'public');
        }

        $mhs->update($updateData);

        if ($isEmailChanged) {
            $location = $this->resolveLocation($ip);
            $time = now()->translatedFormat('d F Y, H:i') . ' WIB';

            try {
                Mail::to($emailLama)->send(new SecurityAlertMail(
                    user: $mhs,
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

        if ($isPasswordChanged && !empty($mhs->email)) {
            $location = $location ?? $this->resolveLocation($ip);
            $time = $time ?? (now()->translatedFormat('d F Y, H:i') . ' WIB');

            try {
                Mail::to($mhs->email)->send(new SecurityAlertMail(
                    user: $mhs,
                    changeType: 'password',
                    time: $time,
                    ipAddress: $ip,
                    location: $location,
                    device: $userAgent,
                    byAdmin: true
                ));
            } catch (\Throwable $e) {
                Log::error("Gagal mengirim notifikasi perubahan password ke {$mhs->email}: " . $e->getMessage());
            }
        }

        return $mhs;
    }

    /**
     * Toggle status aktif/nonaktif akun.
     */
    public function toggleStatus(Pengguna $mhs): bool
    {
        $mhs->aktif = !$mhs->aktif;
        $mhs->save();

        if (!$mhs->aktif) {
            $this->revokeUserAccess($mhs);

            if (!empty($mhs->email)) {
                try {
                    Mail::to($mhs->email)->send(new AccountDeactivatedMail($mhs));
                } catch (\Throwable $e) {
                    Log::warning('Gagal mengirim email penonaktifan akun mahasiswa: ' . $e->getMessage());
                }
            }
        } elseif (!empty($mhs->email)) {
            try {
                Mail::to($mhs->email)->send(new AccountActivatedMail($mhs));
            } catch (\Throwable $e) {
                Log::warning('Gagal mengirim email pengaktifan akun mahasiswa: ' . $e->getMessage());
            }
        }

        return $mhs->aktif;
    }

    /**
     * Hapus akun (soft hide: tampil = false).
     */
    public function deleteMahasiswa(Pengguna $mhs): void
    {
        $mhs->tampil = false;
        $mhs->save();

        $this->revokeUserAccess($mhs);
    }

    /**
     * Reset password ke password acak (min 10 karakter, kombinasi huruf besar/kecil/angka).
     */
    public function resetPassword(Pengguna $mhs): string
    {
        $newPassword = Str::password(12, true, true, false, false);
        $mhs->password_hash = Hash::make($newPassword);
        $mhs->save();

        if (!empty($mhs->email)) {
            try {
                Mail::to($mhs->email)->send(new ResetPasswordMail($mhs, $newPassword));
            } catch (\Throwable $e) {
                Log::error("Gagal mengirim email reset password ke {$mhs->email}: " . $e->getMessage());
            }
        }

        return $newPassword;
    }

    /**
     * Mencabut session dan personal access token akun saat dinonaktifkan atau dihapus.
     */
    public function revokeUserAccess(Pengguna $mhs): void
    {
        // 1. Hapus personal access tokens jika menggunakan Sanctum/HasApiTokens
        if (method_exists($mhs, 'tokens')) {
            $mhs->tokens()->delete();
        }

        // 2. Hapus session jika tabel sessions ada
        if (Schema::hasTable('sessions')) {
            DB::table('sessions')->where('user_id', $mhs->id)->delete();
        }
    }
}

