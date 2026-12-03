<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    // Nama tabel di PostgreSQL
    protected $table = 'peminjaman'; 

    protected $guarded = ['id'];

    protected $casts = [
        'tanggal_pinjam'       => 'date',
        'tanggal_kembali'      => 'date',
        'tanggal_disetujui'    => 'datetime',
        'tanggal_bayar'        => 'datetime',
        'tanggal_diambil'      => 'datetime',
        'tanggal_dikembalikan' => 'datetime',
    ];

    public function effectiveTotalBiaya(): float
    {
        $saved = $this->attributes['total_biaya'] ?? null;
        if ($saved !== null && (float) $saved > 0) {
            return (float) $saved;
        }
        $biayaSatuan = (float) ($this->alat->biaya_pinjam ?? 0);
        $jumlah = max(1, (int) ($this->jumlah ?? 1));
        return $biayaSatuan * $jumlah;
    }

    public function effectiveStatusPembayaran(): string
    {
        if ($this->effectiveTotalBiaya() <= 0) {
            return 'gratis';
        }
        $raw = strtolower(trim((string) ($this->attributes['status_pembayaran'] ?? '')));
        return $raw === 'lunas' ? 'lunas' : 'belum_bayar';
    }

    public function isPengambilanLocked(): bool
    {
        return $this->effectiveTotalBiaya() > 0 && $this->effectiveStatusPembayaran() !== 'lunas';
    }

    public function user()
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }

    public function alat()
    {
        return $this->belongsTo(Alat::class, 'alat_id');
    }

    public function ukm()
    {
        return $this->belongsTo(Ukm::class, 'ukm_id');
    }
}
