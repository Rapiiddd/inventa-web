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

    public function getFotoKtmUrlAttribute(): ?string
    {
        if (!$this->foto_ktm) {
            return null;
        }
        return asset('images/foto_ktm/' . $this->foto_ktm);
    }
}
