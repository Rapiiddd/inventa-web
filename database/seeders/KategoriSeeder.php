<?php

namespace Database\Seeders;

use App\Models\Alat;
use App\Models\Kategori;
use App\Models\Ukm;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ukm = Ukm::first();

        $kategoris = [
            [
                'nama' => 'Dokumentasi',
                'deskripsi' => 'Visual Audio & Tangkapan Citra',
                'aktif' => true,
                'alat' => ['Kamera DSLR Canon', 'Sony Mirrorless A7', 'Lensa 50mm f/1.8', 'Tripod Beike', 'Ring Light LED'],
            ],
            [
                'nama' => 'Audio & Sound System',
                'deskripsi' => 'Penguat Suara & Akustik Panggung',
                'aktif' => true,
                'alat' => ['Mixer Audio 8 Channel', 'Mic Wireless Shure', 'Portable Speaker Baretone', 'Kabel XLR 10m'],
            ],
            [
                'nama' => 'Peralatan Fisik & Olahraga',
                'deskripsi' => 'Ketangkasan, Outdoor & Lapangan',
                'aktif' => true,
                'alat' => ['Matras Senam', 'Bola Futsal Molten', 'Net Voli', 'Tenda Dome 4P', 'Rompi Latihan'],
            ],
            [
                'nama' => 'Multimedia & IT',
                'deskripsi' => 'Komputasi, Jaringan & Visual Presentation',
                'aktif' => true,
                'alat' => ['Proyektor Epson HDMI', 'Video Switcher Blackmagic', 'HDMI Splitter 4 Port', 'Kabel LAN Cat6 50m'],
            ],
            [
                'nama' => 'Kostum & Perlengkapan Panggung',
                'deskripsi' => 'Teater, Seni Budaya & Efek Khusus',
                'aktif' => true,
                'alat' => ['Par Light RGB', 'Smoke Machine 900W', 'Kostum Adat Jawa'],
            ],
            [
                'nama' => 'Kelistrikan & Kabel',
                'deskripsi' => 'Distribusi Daya & Kelistrikan Lapangan',
                'aktif' => false,
                'alat' => [], // Nonaktif tanpa alat
            ],
            [
                'nama' => 'Dekorasi & Pameran',
                'deskripsi' => 'Partisi, Banner Stand & Backdrop',
                'aktif' => false,
                'alat' => [], // Nonaktif
            ],
            [
                'nama' => 'Perlengkapan Medis & P3K',
                'deskripsi' => 'Kotak P3K, Tandu & Alat Medis Darurat',
                'aktif' => true,
                'alat' => ['Tandu Lipat Aluminium', 'Kotak P3K Lengkap'],
            ],
        ];

        foreach ($kategoris as $item) {
            $kategori = Kategori::updateOrCreate(
                ['nama' => $item['nama']],
                [
                    'deskripsi' => $item['deskripsi'],
                    'aktif' => $item['aktif'],
                ]
            );

            if ($ukm && !empty($item['alat'])) {
                foreach ($item['alat'] as $namaAlat) {
                    Alat::firstOrCreate(
                        [
                            'ukm_id' => $ukm->id,
                            'nama_alat' => $namaAlat,
                        ],
                        [
                            'kategori_id' => $kategori->id,
                            'deskripsi' => 'Alat operasional UKM ' . $ukm->nama_ukm,
                            'aktif' => true,
                        ]
                    );
                }
            }
        }
    }
}

