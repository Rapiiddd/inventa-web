<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class RegisterKtmTest extends TestCase
{
    use DatabaseTransactions;

    public function test_register_dan_verify_dengan_foto_ktm(): void
    {
        Mail::fake();

        // Ambil salah satu prodi
        $prodi = DB::table('prodi')->first();
        if (!$prodi) {
            $prodiId = DB::table('prodi')->insertGetId([
                'nama'   => 'Teknik Informatika Test',
                'status' => true,
            ]);
        } else {
            $prodiId = $prodi->id;
        }

        $email = 'mhs_ktm_test_' . uniqid() . '@mhs.polines.ac.id';
        $nim = 'NIM' . rand(100000, 999999);

        // Buat file fake image untuk KTM
        $file = UploadedFile::fake()->image('ktm_mahasiswa.jpg', 600, 400);

        // 1. Panggil endpoint register
        $response = $this->postJson('/api/register', [
            'nama'     => 'Mahasiswa KTM Test',
            'nim'      => $nim,
            'email'    => $email,
            'no_hp'    => '081234567890',
            'password' => 'password123',
            'prodi_id' => $prodiId,
            'foto_ktm' => $file,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'message' => 'OTP dikirim ke email',
            'email'   => $email,
        ]);

        // Cek data cache
        $cache = Cache::store('file')->get('reg:' . strtolower($email));
        $this->assertNotNull($cache);
        $this->assertNotEmpty($cache['data']['temp_ktm']);
        $tempFileName = $cache['data']['temp_ktm'];

        $tempPath = public_path('images/foto_ktm/' . $tempFileName);
        $this->assertFileExists($tempPath);

        // Mock OTP: buat OTP yang diketahui
        $fixedOtp = '123456';
        $cache['otp'] = \Illuminate\Support\Facades\Hash::make($fixedOtp);
        Cache::store('file')->put('reg:' . strtolower($email), $cache, now()->addMinutes(10));

        // 2. Panggil endpoint verify
        $verifyResponse = $this->postJson('/api/register/verify', [
            'email' => $email,
            'otp'   => $fixedOtp,
        ]);

        $verifyResponse->assertStatus(201);
        $verifyData = $verifyResponse->json();
        $this->assertArrayHasKey('id', $verifyData);
        $userId = $verifyData['id'];

        // Cek tabel pengguna
        $user = DB::table('pengguna')->where('id', $userId)->first();
        $this->assertNotNull($user);
        $this->assertNotEmpty($user->foto_ktm);

        // Cek format nama file: id pengguna_timestamp.ext
        $this->assertMatchesRegularExpression('/^' . $userId . '_\d+\.jpg$/', $user->foto_ktm);

        // Cek file fisik di folder web server lokasi inventa/public/images/foto_ktm
        $finalPath = public_path('images/foto_ktm/' . $user->foto_ktm);
        $this->assertFileExists($finalPath);

        // File temp lama harus sudah dipindahkan
        $this->assertFileDoesNotExist($tempPath);

        // Hapus file test yang dibuat
        if (file_exists($finalPath)) {
            @unlink($finalPath);
        }
    }
}
