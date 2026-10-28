<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mahasiswas = [
            [
                'nama'          => 'Muhammad Rizky Pratama',
                'nim'           => '3.34.25.1.01',
                'email'         => 'rizky.pratama@mhs.polines.ac.id',
                'no_hp'         => '081234567801',
                'aktif'         => true,
                'tampil'        => true,
                'last_login_at' => now()->subDays(1),
            ],
            [
                'nama'          => 'Annisa Dwi Rahmawati',
                'nim'           => '3.34.25.1.02',
                'email'         => 'annisa.dwi@mhs.polines.ac.id',
                'no_hp'         => '081234567802',
                'aktif'         => true,
                'tampil'        => true,
                'last_login_at' => now()->subHours(6),
            ],
            [
                'nama'          => 'Bagus Hendrawan',
                'nim'           => '3.34.25.1.03',
                'email'         => 'bagus.hendrawan@mhs.polines.ac.id',
                'no_hp'         => '081234567803',
                'aktif'         => false,
                'tampil'        => true,
                'last_login_at' => now()->subDays(15),
            ],
            [
                'nama'          => 'Dewi Anggraini',
                'nim'           => '3.34.25.1.04',
                'email'         => 'dewi.anggraini@mhs.polines.ac.id',
                'no_hp'         => '081234567804',
                'aktif'         => true,
                'tampil'        => true,
                'last_login_at' => null,
            ],
            [
                'nama'          => 'Eko Prasetyo Utomo',
                'nim'           => '3.34.25.1.05',
                'email'         => 'eko.prasetyo@mhs.polines.ac.id',
                'no_hp'         => '081234567805',
                'aktif'         => true,
                'tampil'        => true,
                'last_login_at' => now()->subDays(3),
            ],
            [
                'nama'          => 'Fitriani Indah Lestari',
                'nim'           => '3.34.25.1.06',
                'email'         => 'fitriani.indah@mhs.polines.ac.id',
                'no_hp'         => '081234567806',
                'aktif'         => false,
                'tampil'        => true,
                'last_login_at' => null,
            ],
            [
                'nama'          => 'Gilang Ramadhan',
                'nim'           => '3.34.25.1.07',
                'email'         => 'gilang.ramadhan@mhs.polines.ac.id',
                'no_hp'         => '081234567807',
                'aktif'         => true,
                'tampil'        => true,
                'last_login_at' => now()->subWeeks(1),
            ],
            [
                'nama'          => 'Hasan Basri (Hidden)',
                'nim'           => '3.34.25.1.08',
                'email'         => 'hasan.basri@mhs.polines.ac.id',
                'no_hp'         => '081234567808',
                'aktif'         => false,
                'tampil'        => false,
                'last_login_at' => now()->subMonths(2),
            ],
            [
                'nama'          => 'Intan Permata (Hidden)',
                'nim'           => '3.34.25.1.09',
                'email'         => 'intan.permata@mhs.polines.ac.id',
                'no_hp'         => '081234567809',
                'aktif'         => true,
                'tampil'        => false,
                'last_login_at' => null,
            ],
        ];

        foreach ($mahasiswas as $item) {
            Pengguna::updateOrCreate(
                ['email' => $item['email']],
                [
                    'nama'          => $item['nama'],
                    'nim'           => $item['nim'],
                    'password_hash' => Hash::make('password123'),
                    'no_hp'         => $item['no_hp'],
                    'foto_profil'   => null,
                    'aktif'         => $item['aktif'],
                    'role_id'       => Pengguna::ROLE_MAHASISWA,
                    'tampil'        => $item['tampil'],
                    'last_login_at' => $item['last_login_at'],
                ]
            );
        }
    }
}

