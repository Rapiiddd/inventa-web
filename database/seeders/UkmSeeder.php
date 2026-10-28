<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use App\Models\Ukm;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class UkmSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Minimal 6 data (kombinasi aktif/nonaktif, dengan/tanpa admin, dengan/tanpa logo)
     * agar paginasi 5 per halaman terlihat.
     */
    public function run(): void
    {
        // Pastikan direktori storage ukm ada
        Storage::disk('public')->makeDirectory('ukm');

        // Buat dummy logo sederhana untuk seeder jika belum ada
        $sampleLogoPath = 'ukm/sample_logo.png';
        if (!Storage::disk('public')->exists($sampleLogoPath)) {
            // Gambar 1x1 png transparan
            $png1x1 = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
            Storage::disk('public')->put($sampleLogoPath, $png1x1);
        }

        // Ambil admin UKM yang tersedia (role_id = 2)
        $admins = Pengguna::where('role_id', 2)
            ->where('tampil', true)
            ->orderBy('id', 'asc')
            ->get();

        $admin1 = $admins->get(0); // Aktif
        $admin2 = $admins->get(1); // Nonaktif (Haqqi Raya)
        $admin3 = $admins->get(2); // Aktif

        $ukms = [
            [
                'nama_ukm' => 'UKM Fotografi & Videografi',
                'email_ukm' => 'fotografi@polines.ac.id',
                'no_telepon' => '081234567801',
                'lokasi' => 'Gedung PKM Lt. 2, Ruang 204',
                'admin_id' => $admin1?->id,
                'logo' => $sampleLogoPath, // dengan logo
                'aktif' => true,           // aktif
            ],
            [
                'nama_ukm' => 'UKM Musik & Band',
                'email_ukm' => 'musik@polines.ac.id',
                'no_telepon' => '081234567802',
                'lokasi' => 'Studio Seni Kampus Barat',
                'admin_id' => $admin2?->id, // admin nonaktif
                'logo' => null,             // tanpa logo
                'aktif' => true,            // aktif
            ],
            [
                'nama_ukm' => 'UKM Olahraga',
                'email_ukm' => 'olahraga@polines.ac.id',
                'no_telepon' => '081234567803',
                'lokasi' => 'Gelanggang Mahasiswa',
                'admin_id' => $admin3?->id,
                'logo' => null,             // tanpa logo
                'aktif' => false,           // nonaktif
            ],
            [
                'nama_ukm' => 'UKM Robotika & IT',
                'email_ukm' => 'robotika@polines.ac.id',
                'no_telepon' => '081234567804',
                'lokasi' => 'Lab Riset Terpadu Lt. 3',
                'admin_id' => null,         // tanpa admin
                'logo' => $sampleLogoPath, // dengan logo
                'aktif' => true,            // aktif
            ],
            [
                'nama_ukm' => 'UKM KSR PMI',
                'email_ukm' => 'ksrpmi@polines.ac.id',
                'no_telepon' => '081234567805',
                'lokasi' => 'Posko Medis Kampus Pusat',
                'admin_id' => null,         // tanpa admin
                'logo' => null,             // tanpa logo
                'aktif' => false,           // nonaktif
            ],
            [
                'nama_ukm' => 'UKM Penalaran & Riset Mahasiswa',
                'email_ukm' => 'penalaran@polines.ac.id',
                'no_telepon' => '081234567806',
                'lokasi' => 'Gedung Perpustakaan Lt. 3',
                'admin_id' => null,         // tanpa admin
                'logo' => null,             // tanpa logo
                'aktif' => true,            // aktif
            ],
            [
                'nama_ukm' => 'UKM Resimen Mahasiswa',
                'email_ukm' => 'menwa@polines.ac.id',
                'no_telepon' => '081234567807',
                'lokasi' => 'Markas Komando Menwa',
                'admin_id' => null,
                'logo' => null,
                'aktif' => true,
            ],
        ];

        foreach ($ukms as $item) {
            Ukm::updateOrCreate(
                ['nama_ukm' => $item['nama_ukm']],
                $item
            );
        }
    }
}
