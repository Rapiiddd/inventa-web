<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; 

class Pengguna extends Authenticatable
{
    use HasApiTokens, Notifiable;

    // Konstanta role
    const ROLE_ADMIN_APK    = 1;
    const ROLE_ADMIN_UKM    = 2;
    const ROLE_MAHASISWA    = 3;

    protected $table = 'pengguna';

    protected $fillable = [
        'nama',
        'nim',
        'email',
        'password_hash',
        'no_hp',
        'foto_profil',
        'foto_ktm',
        'aktif',
        'role_id',
        'last_login_at',
        'tampil',
        'prodi_id',
    ];

    protected $hidden = [
        'password_hash',
    ];

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
            'tampil' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    // Mengarahkan password Auth ke kolom password_hash
    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function ukm()
    {
        return $this->hasOne(Ukm::class, 'admin_id');
    }

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'prodi_id');
    }

    public function resolveFotoProfilDiskPath(): ?string
    {
        if (!$this->foto_profil) {
            return null;
        }
        $clean = ltrim(str_replace('\\', '/', trim($this->foto_profil)), '/');
        if ($clean === '' || $clean === '-' || $clean === 'custom_avatar') {
            return null;
        }
        if (str_starts_with($clean, 'storage/')) {
            $clean = substr($clean, strlen('storage/'));
        }
        $disk = \Illuminate\Support\Facades\Storage::disk('public');
        if ($disk->exists($clean)) {
            return $clean;
        }
        if (!str_starts_with($clean, 'profil/') && $disk->exists('profil/' . $clean)) {
            return 'profil/' . $clean;
        }
        return null;
    }

    public function getFotoProfilUrlAttribute(): ?string
    {
        if (!$this->foto_profil) {
            return null;
        }
        $raw = trim($this->foto_profil);
        if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://')) {
            return $raw;
        }
        $diskPath = $this->resolveFotoProfilDiskPath();
        return $diskPath ? asset('storage/' . $diskPath) : null;
    }

    public function getFotoKtmUrlAttribute(): ?string
    {
        if (!$this->foto_ktm) {
            return null;
        }
        $raw = trim($this->foto_ktm);
        if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://')) {
            return $raw;
        }
        if (is_file(public_path('images/foto_ktm/' . $raw))) {
            return asset('images/foto_ktm/' . $raw);
        }
        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($raw)) {
            return asset('storage/' . $raw);
        }
        return asset('images/foto_ktm/' . $raw);
    }
}
