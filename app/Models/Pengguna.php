<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; 

class Pengguna extends Authenticatable
{
    use HasApiTokens, Notifiable; 
    protected $table = 'pengguna';

    protected $fillable = [
        'nama', 'nim', 'email', 'password_hash', 'no_hp', 'foto_profil', 'aktif', 'role_id'
    ];

    protected $hidden = [
        'password_hash',
    ];

    // Mengarahkan password Auth ke kolom password_hash
    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }
}