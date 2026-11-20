<?php

namespace Database\Seeders;

use App\Models\Prodi;
use Illuminate\Database\Seeder;

class ProdiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $list = [
            'D3 Teknik Informatika',
            'D4 Teknologi Rekayasa Komputer',
            'D3 Teknik Elektronika',
            'D4 Teknologi Rekayasa Elektronika',
            'D3 Teknik Telekomunikasi',
            'D4 Teknik Telekomunikasi',
            'D3 Teknik Listrik',
            'D4 Teknologi Rekayasa Instalasi Listrik',
            'D3 Teknik Mesin',
            'D4 Teknik Mesin Produksi dan Perawatan',
            'D3 Teknik Konversi Energi',
            'D4 Teknologi Rekayasa Pembangkit Energi',
            'D3 Konstruksi Sipil',
            'D3 Teknik Konstruksi Gedung',
            'D4 Teknik Perawatan dan Perbaikan Gedung',
            'D4 Perancangan Jalan dan Jembatan',
            'D4 Manajemen Proyek Konstruksi',
            'D3 Akuntansi',
            'D4 Komputerisasi Akuntansi',
            'D3 Keuangan dan Perbankan',
            'D4 Perbankan Syariah',
            'D4 Akuntansi Manajerial',
            'D4 Analis Keuangan',
            'D3 Administrasi Bisnis',
            'D4 Administrasi Bisnis Terapan',
            'D3 Manajemen Pemasaran',
            'D4 Manajemen Bisnis Internasional',
        ];

        foreach ($list as $nama) {
            Prodi::updateOrCreate(
                ['nama' => $nama],
                ['status' => true]
            );
        }
    }
}
