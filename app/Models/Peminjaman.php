<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Peminjaman extends Model
{
    use HasFactory;

    // Ubah dari 'peminjamans' menjadi 'peminjaman' sesuai nama tabel di PostgreSQL
    protected $table = 'peminjaman'; 

    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Peminjam (tabel `pengguna`). Kolom FK bisa `pengguna_id` (migration)
     * atau `user_id` (skema lama), jadi dideteksi otomatis.
     */
    public function peminjam()
    {
        static $fk = null;
        $fk ??= Schema::hasColumn($this->getTable(), 'pengguna_id') ? 'pengguna_id' : 'user_id';

        return $this->belongsTo(Pengguna::class, $fk);
    }

    public function alat()
    {
        return $this->belongsTo(Alat::class, 'alat_id');
    }
}
