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

    public function resolveFotoDiskPath(): ?string
    {
        if (!$this->foto) {
            return null;
        }
        $clean = ltrim(str_replace('\\', '/', trim($this->foto)), '/');
        if ($clean === '' || $clean === '-') {
            return null;
        }
        if (str_starts_with($clean, 'storage/')) {
            $clean = substr($clean, strlen('storage/'));
        }
        $disk = \Illuminate\Support\Facades\Storage::disk('public');
        if ($disk->exists($clean)) {
            return $clean;
        }
        if (!str_starts_with($clean, 'alat/') && $disk->exists('alat/' . $clean)) {
            return 'alat/' . $clean;
        }
        return null;
    }

    public function getFotoUrlAttribute(): ?string
    {
        if (!$this->foto) {
            return null;
        }
        $raw = trim($this->foto);
        if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://')) {
            return $raw;
        }
        $diskPath = $this->resolveFotoDiskPath();
        return $diskPath ? asset('storage/' . $diskPath) : null;
    }
}