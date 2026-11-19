<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        // Kosongkan tabel kategori terlebih dahulu agar tidak duplikat
        Kategori::truncate();

        // Daftar kategori 1 kata
        $kategoriList = [
            ['nama_kategori' => 'Elektronik'],
            ['nama_kategori' => 'Audio'],
            ['nama_kategori' => 'Kamera'],
            ['nama_kategori' => 'Outdoor'],
            
            
        ];

        foreach ($kategoriList as $kategori) {
            Kategori::create($kategori);
        }
    }
}