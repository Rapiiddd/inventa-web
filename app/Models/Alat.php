<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Alat extends Model
{
    use HasFactory;

    protected $table = 'alat';

    // Sesuaikan hanya dengan kolom yang ada di database saat ini
    protected $fillable = [
        'ukm_id',
        'kategori_id',
        'nama_alat',
        'deskripsi',
        'kode_aset',
        'foto',
        'biaya_pinjam',
        'status',
        'aktif',

    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

     public function ukm(): BelongsTo
    {
        return $this->belongsTo(Ukm::class, 'ukm_id');
    }
}