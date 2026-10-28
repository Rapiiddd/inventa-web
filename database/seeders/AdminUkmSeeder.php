<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUkmSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admins = [
            [
                'nama' => 'Achmad Hanafi',
                'nim' => '2105346001',
                'email' => 'achmad.h@polines.ac.id',
                'no_hp' => '081244558901',
                'aktif' => true,
                'last_login_at' => now()->subDays(2),
            ],
            [
                'nama' => 'Haqqi Raya',
                'nim' => '2105346002',
                'email' => 'haqqi.raya@polines.ac.id',
                'no_hp' => '081244558902',
                'aktif' => false,
                'last_login_at' => now()->subDays(10),
            ],
            [
                'nama' => 'Rafid A. Pratama',
                'nim' => '2105346003',
                'email' => 'rafid.p@polines.ac.id',
                'no_hp' => '081244558903',
                'aktif' => true,
                'last_login_at' => now()->subHours(5),
            ],
            [
                'nama' => 'Dimas Wicaksono',
                'nim' => '2105346004',
                'email' => 'dimas.w@polines.ac.id',
                'no_hp' => '081244558904',
                'aktif' => true,
                'last_login_at' => null,
            ],
            [
                'nama' => 'Bintang Nur Cahya',
                'nim' => '2105346005',
                'email' => 'bintang.nc@polines.ac.id',
                'no_hp' => '081244558905',
                'aktif' => true,
                'last_login_at' => now()->subDays(1),
            ],
            [
                'nama' => 'Siti Aisyah Putri',
                'nim' => '2105346006',
                'email' => 'siti.aisyah@polines.ac.id',
                'no_hp' => '081244558906',
                'aktif' => false,
                'last_login_at' => now()->subWeeks(3),
            ],
            [
                'nama' => 'Fajar Nugroho',
                'nim' => '2105346007',
                'email' => 'fajar.nugroho@polines.ac.id',
                'no_hp' => '081244558907',
                'aktif' => true,
                'last_login_at' => now()->subMinutes(30),
            ],
            [
                'nama' => 'Nabila Kusuma',
                'nim' => '2105346008',
                'email' => 'nabila.k@polines.ac.id',
                'no_hp' => '081244558908',
                'aktif' => true,
                'last_login_at' => null,
            ],
            [
                'nama' => 'Rizky Ramadhan',
                'nim' => '2105346009',
                'email' => 'rizky.r@polines.ac.id',
                'no_hp' => '081244558909',
                'aktif' => true,
                'last_login_at' => now()->subDays(4),
            ],
            [
                'nama' => 'Alif Firmansyah',
                'nim' => '2105346010',
                'email' => 'alif.firman@polines.ac.id',
                'no_hp' => '081244558910',
                'aktif' => false,
                'last_login_at' => now()->subMonths(1),
            ],
            [
                'nama' => 'Tiara Maharani',
                'nim' => '2105346011',
                'email' => 'tiara.m@polines.ac.id',
                'no_hp' => '081244558911',
                'aktif' => true,
                'last_login_at' => now()->subHours(2),
            ],
            [
                'nama' => 'Yoga Pratama',
                'nim' => '2105346012',
                'email' => 'yoga.pratama@polines.ac.id',
                'no_hp' => '081244558912',
                'aktif' => true,
                'last_login_at' => now()->subDays(7),
            ],
        ];

        foreach ($admins as $admin) {
            Pengguna::updateOrCreate(
                ['email' => $admin['email']],
                [
                    'nama' => $admin['nama'],
                    'nim' => $admin['nim'],
                    'password_hash' => Hash::make('password123'),
                    'no_hp' => $admin['no_hp'],
                    'foto_profil' => null,
                    'aktif' => $admin['aktif'],
                    'role_id' => 2,
                    'tampil' => true,
                    'last_login_at' => $admin['last_login_at'],
                ]
            );
        }
    }
}

