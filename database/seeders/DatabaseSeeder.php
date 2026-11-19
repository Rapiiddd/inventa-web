<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {

        Pengguna::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password_hash' => Hash::make('password'),
        ]);
    }
}
