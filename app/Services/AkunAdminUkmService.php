<?php

namespace App\Services;

use App\Mail\AccountActivatedMail;
use App\Mail\AccountDeactivatedMail;
use App\Mail\ResetPasswordMail;
use App\Mail\SecurityAlertMail;
use App\Models\Pengguna;
use App\Models\Ukm;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AkunAdminUkmService
{
    /**
     * Mendapatkan statistik ringkasan 3 kartu: total, aktif, nonaktif.
     * Menggunakan satu query agregat COUNT(*) FILTER hanya untuk role_id = 2 AND tampil = true.
     */
    public function getSummaryStats(): object
    {
        $stats = DB::table('pengguna')
            ->selectRaw("
                COUNT(*) FILTER (WHERE role_id = 2 AND tampil = true) as total,
                COUNT(*) FILTER (WHERE role_id = 2 AND tampil = true AND aktif = true) as aktif,
                COUNT(*) FILTER (WHERE role_id = 2 AND tampil = true AND aktif = false) as nonaktif
            ")
            ->first();

        return (object) [
            'total' => (int) ($stats->total ?? 0),
            'aktif' => (int) ($stats->aktif ?? 0),
            'nonaktif' => (int) ($stats->nonaktif ?? 0),
        ];
    }

    /**
     * Mengambil seluruh daftar UKM untuk opsi filter.
     */
    public function getAllUkms(): Collection
    {
        return Ukm::orderBy('nama_ukm', 'asc')->get();
    }

    /**
     * Mengambil daftar akun admin UKM (role_id = 2, tampil = true)
     * dengan paginasi 5 data per halaman dan query string filter/search/sort.
     */
    public function getPaginatedAdmins(array $filters): LengthAwarePaginator
    {
        $query = Pengguna::with('ukm')
            ->where('role_id', 2)
            ->where('tampil', true);

        // Search: nama, nim, email
        if (!empty($filters['search'])) {
            $keyword = '%' . trim($filters['search']) . '%';
            $query->where(function ($q) use ($keyword) {
                $q->where('nama', 'ILIKE', $keyword)
                  ->orWhere('nim', 'ILIKE', $keyword)
                  ->orWhere('email', 'ILIKE', $keyword)
                  ->orWhereHas('ukm', function ($sub) use ($keyword) {
                      $sub->where('nama_ukm', 'ILIKE', $keyword);
                  });
            });
        }

        // Filter UKM berdasarkan ID UKM
        if (!empty($filters['ukm_id'])) {
            $query->whereHas('ukm', function ($q) use ($filters) {
                $q->where('id', $filters['ukm_id']);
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

        // Sort: terbaru (default) | terlama | nama_asc | nama_desc (terbaru dan terlama diurutkan berdasarkan last_login_at)
        $sort = $filters['sort'] ?? 'terbaru';
        switch ($sort) {
            case 'terlama':
                $query->orderByRaw('last_login_at ASC NULLS LAST')->orderBy('id', 'asc');
                break;
            case 'nama_asc':
                $query->orderBy('nama', 'asc')->orderBy('id', 'asc');
                break;
            case 'nama_desc':
                $query->orderBy('nama', 'desc')->orderBy('id', 'desc');
                break;
            case 'terbaru':
            default:
                $query->orderByRaw('last_login_at DESC NULLS LAST')->orderBy('id', 'desc');
                break;
        }

        return $query->paginate(5)->withQueryString();
    }

    /**
     * Cari admin UKM berdasarkan ID. Gagal jika role_id != 2 atau tampil = false.
     */
    public function findAdminUkm(int $id): Pengguna
    {
        return Pengguna::with('ukm')
            ->where('role_id', 2)
            ->where('tampil', true)
            ->findOrFail($id);
    }

    /**
     * Mengambil daftar UKM yang belum memiliki admin (atau UKM milik admin saat ini).
     */
    public function getAvailableUkms(?int $currentAdminId = null): Collection
    {
        return Ukm::query()
            ->where(function ($q) use ($currentAdminId) {
                $q->whereNull('admin_id');
                if ($currentAdminId) {
                    $q->orWhere('admin_id', $currentAdminId);
                }
            })
            ->orderBy('nama_ukm', 'asc')
            ->get();
    }

    /**
     * Membuat akun admin UKM baru.
     */
    public function createAdmin(array $data, $fotoProfil = null): Pengguna
    {
        $fotoPath = null;
        if ($fotoProfil && $fotoProfil->isValid()) {
            $fotoPath = $fotoProfil->store('profil', 'public');
        }

        $admin = Pengguna::create([
            'nama' => $data['nama'],
            'nim' => !empty($data['nim']) ? $data['nim'] : null,
            'email' => $data['email'],
            'password_hash' => Hash::make($data['password']),
            'no_hp' => $data['no_hp'] ?? null,
            'foto_profil' => $fotoPath,
            'aktif' => true,
            'role_id' => 2,
            'tampil' => true,
        ]);

        if (!empty($data['ukm_id'])) {
            Ukm::where('id', $data['ukm_id'])->update(['admin_id' => $admin->id]);
        }

        return $admin;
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
     * Memperbarui akun admin UKM.
     */
    public function updateAdmin(Pengguna $admin, array $data, $fotoProfil = null, ?string $ip = null, ?string $userAgent = null): Pengguna
    {
        $emailLama = $admin->email;
        $emailBaru = $data['email'] ?? $emailLama;
        $isEmailChanged = !empty($emailLama) && strtolower(trim($emailLama)) !== strtolower(trim($emailBaru));

        $updateData = [
            'nama' => $data['nama'],
            'nim' => !empty($data['nim']) ? $data['nim'] : null,
            'email' => $data['email'],
            'no_hp' => $data['no_hp'] ?? null,
        ];

        $isPasswordChanged = !empty($data['password']);
        if ($isPasswordChanged) {
            $updateData['password_hash'] = Hash::make($data['password']);
        }

        if ($fotoProfil && $fotoProfil->isValid()) {
            if ($admin->foto_profil && Storage::disk('public')->exists($admin->foto_profil)) {
                Storage::disk('public')->delete($admin->foto_profil);
            }
            $updateData['foto_profil'] = $fotoProfil->store('profil', 'public');
        }

        $admin->update($updateData);

        if ($isEmailChanged) {
            $location = $this->resolveLocation($ip);
            $time = now()->translatedFormat('d F Y, H:i') . ' WIB';

            try {
                Mail::to($emailLama)->send(new SecurityAlertMail(
                    user: $admin,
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

        if ($isPasswordChanged && !empty($admin->email)) {
            $location = $location ?? $this->resolveLocation($ip);
            $time = $time ?? (now()->translatedFormat('d F Y, H:i') . ' WIB');

            try {
                Mail::to($admin->email)->send(new SecurityAlertMail(
                    user: $admin,
                    changeType: 'password',
                    time: $time,
                    ipAddress: $ip,
                    location: $location,
                    device: $userAgent,
                    byAdmin: true
                ));
            } catch (\Throwable $e) {
                Log::error("Gagal mengirim notifikasi perubahan password ke {$admin->email}: " . $e->getMessage());
            }
        }

        if (array_key_exists('ukm_id', $data)) {
            // Lepas admin_id dari UKM lama jika berbeda
            Ukm::where('admin_id', $admin->id)
                ->when(!empty($data['ukm_id']), fn ($q) => $q->where('id', '!=', $data['ukm_id']))
                ->update(['admin_id' => null]);

            // Tugaskan ke UKM baru jika dipilih
            if (!empty($data['ukm_id'])) {
                Ukm::where('id', $data['ukm_id'])->update(['admin_id' => $admin->id]);
            }
        }

        return $admin;
    }

    /**
     * Toggle status aktif/nonaktif akun.
     */
    public function toggleStatus(Pengguna $admin): bool
    {
        $admin->aktif = !$admin->aktif;
        $admin->save();

        if (!$admin->aktif) {
            $this->revokeUserAccess($admin);

            if (!empty($admin->email)) {
                try {
                    Mail::to($admin->email)->send(new AccountDeactivatedMail($admin));
                } catch (\Throwable $e) {
                    Log::warning('Gagal mengirim email penonaktifan akun admin UKM: ' . $e->getMessage());
                }
            }
        } elseif (!empty($admin->email)) {
            try {
                Mail::to($admin->email)->send(new AccountActivatedMail($admin));
            } catch (\Throwable $e) {
                Log::warning('Gagal mengirim email pengaktifan akun admin UKM: ' . $e->getMessage());
            }
        }

        return $admin->aktif;
    }

    /**
     * Hapus akun (soft hide: tampil = false).
     */
    public function deleteAdmin(Pengguna $admin): void
    {
        $admin->tampil = false;
        $admin->save();

        $this->revokeUserAccess($admin);
    }

    /**
     * Reset password ke password acak (min 10 karakter).
     */
    public function resetPassword(Pengguna $admin): string
    {
        $newPassword = Str::password(12, true, true, false, false);
        $admin->password_hash = Hash::make($newPassword);
        $admin->save();

        if (!empty($admin->email)) {
            try {
                Mail::to($admin->email)->send(new ResetPasswordMail($admin, $newPassword));
            } catch (\Throwable $e) {
                Log::error("Gagal mengirim email reset password ke {$admin->email}: " . $e->getMessage());
            }
        }

        return $newPassword;
    }

    /**
     * Mencabut session dan personal access token akun saat dinonaktifkan atau dihapus.
     */
    public function revokeUserAccess(Pengguna $admin): void
    {
        // 1. Hapus personal access tokens jika menggunakan Sanctum/HasApiTokens
        if (method_exists($admin, 'tokens')) {
            $admin->tokens()->delete();
        }

        // 2. Hapus session jika tabel sessions ada
        if (Schema::hasTable('sessions')) {
            DB::table('sessions')->where('user_id', $admin->id)->delete();
        }
    }
}

