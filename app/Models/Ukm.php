<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ukm extends Model
{
    protected $table = 'ukm';

    protected $fillable = [
        'nama_ukm',
        'email_ukm',
        'admin_id',
        'deskripsi',
        'logo',
        'foto_sampul',
        'lokasi',
        'no_telepon',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
        ];
    }

    /**
     * Relasi ke admin UKM (Pengguna).
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'admin_id');
    }
}

