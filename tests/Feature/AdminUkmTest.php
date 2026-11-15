<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminUkmTest extends TestCase
{
    use DatabaseTransactions;

    protected Pengguna $superAdmin;

    protected function setUp(): void
    {
        parent::setUp();

        // Cari atau buat super admin (role_id = 1) untuk authentication
        $this->superAdmin = Pengguna::firstOrCreate(
            ['email' => 'admin_apk_test@polines.ac.id'],
            [
                'nama' => 'Admin Test',
                'password_hash' => Hash::make('password123'),
                'aktif' => true,
                'role_id' => 1,
                'tampil' => true,
            ]
        );
    }

    public function test_daftar_admin_ukm_can_be_rendered(): void
    {
        $response = $this->actingAs($this->superAdmin)->get(route('manajemen_admin'));

        $response->assertStatus(200);
        $response->assertSee('Manajemen Akun Admin UKM');
        $response->assertSee('Menampilkan');
    }

    public function test_create_admin_ukm_success(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('avatar.jpg');
        $nim = substr(time() . rand(100, 999), 0, 10);
        $email = 'adminbaru_' . uniqid() . '@test.com';

        $response = $this->actingAs($this->superAdmin)->post(route('store_adminukm'), [
            'nama' => 'Admin Baru Test',
            'nim' => $nim,
            'email' => $email,
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'no_hp' => '0812999999',
            'foto_profil' => $file,
        ]);

        $response->assertRedirect(route('create_adminukm'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('pengguna', [
            'nama' => 'Admin Baru Test',
            'email' => $email,
            'role_id' => 2,
            'aktif' => true,
            'tampil' => true,
        ]);
    }

    public function test_update_admin_ukm_success(): void
    {
        $nim = substr(time() . rand(100, 999), 0, 10);
        $email = 'adminedit_' . uniqid() . '@test.com';

        $admin = Pengguna::create([
            'nama' => 'Admin Edit Test',
            'nim' => $nim,
            'email' => $email,
            'password_hash' => Hash::make('password123'),
            'aktif' => true,
            'role_id' => 2,
            'tampil' => true,
        ]);

        $response = $this->actingAs($this->superAdmin)->put(route('update_adminukm', $admin->id), [
            'nama' => 'Admin Edit Terupdate',
            'nim' => $nim,
            'email' => $email,
            'no_hp' => '0812888888',
        ]);

        $response->assertRedirect(route('manajemen_admin'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('pengguna', [
            'id' => $admin->id,
            'nama' => 'Admin Edit Terupdate',
            'no_hp' => '0812888888',
        ]);
    }

    public function test_toggle_status_admin_ukm(): void
    {
        $nim = substr(time() . rand(100, 999), 0, 10);
        $email = 'admintoggle_' . uniqid() . '@test.com';

        $admin = Pengguna::create([
            'nama' => 'Admin Toggle Test',
            'nim' => $nim,
            'email' => $email,
            'password_hash' => Hash::make('password123'),
            'aktif' => true,
            'role_id' => 2,
            'tampil' => true,
        ]);

        $response = $this->actingAs($this->superAdmin)->patch(route('toggle_status_adminukm', $admin->id));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('pengguna', [
            'id' => $admin->id,
            'aktif' => false,
        ]);
    }

    public function test_delete_admin_ukm_sets_tampil_false(): void
    {
        $nim = substr(time() . rand(100, 999), 0, 10);
        $email = 'adminhapus_' . uniqid() . '@test.com';

        $admin = Pengguna::create([
            'nama' => 'Admin Hapus Test',
            'nim' => $nim,
            'email' => $email,
            'password_hash' => Hash::make('password123'),
            'aktif' => true,
            'role_id' => 2,
            'tampil' => true,
        ]);

        $response = $this->actingAs($this->superAdmin)->delete(route('destroy_adminukm', $admin->id));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('pengguna', [
            'id' => $admin->id,
            'tampil' => false,
        ]);

        // Cek bahwa findAdminUkm untuk admin yang tampil=false menghasilkan 404
        $checkResponse = $this->actingAs($this->superAdmin)->get(route('edit_adminukm', $admin->id));
        $checkResponse->assertStatus(404);
    }

    public function test_reset_password_generates_new_password(): void
    {
        $nim = substr(time() . rand(100, 999), 0, 10);
        $email = 'adminreset_' . uniqid() . '@test.com';

        $admin = Pengguna::create([
            'nama' => 'Admin Reset Test',
            'nim' => $nim,
            'email' => $email,
            'password_hash' => Hash::make('oldpassword'),
            'aktif' => true,
            'role_id' => 2,
            'tampil' => true,
        ]);

        $response = $this->actingAs($this->superAdmin)->post(route('reset_password_adminukm', $admin->id));
        $response->assertSessionHas('reset_password_value');

        $admin->refresh();
        $this->assertFalse(Hash::check('oldpassword', $admin->password_hash));
    }

    public function test_filter_ukm_dan_sort_terbaru_terlama_last_login(): void
    {
        $ukm = \App\Models\Ukm::create([
            'nama_ukm' => 'UKM Filter Test ' . uniqid(),
            'aktif' => true,
        ]);

        $admin1 = Pengguna::create([
            'nama' => 'Admin UKM 1',
            'email' => 'admin1_' . uniqid() . '@test.com',
            'password_hash' => Hash::make('password123'),
            'aktif' => true,
            'role_id' => 2,
            'tampil' => true,
            'last_login_at' => now()->subDays(2),
        ]);
        $ukm->update(['admin_id' => $admin1->id]);

        $admin2 = Pengguna::create([
            'nama' => 'Admin UKM 2',
            'email' => 'admin2_' . uniqid() . '@test.com',
            'password_hash' => Hash::make('password123'),
            'aktif' => true,
            'role_id' => 2,
            'tampil' => true,
            'last_login_at' => now()->subDay(),
        ]);

        // Filter ukm_id
        $response = $this->actingAs($this->superAdmin)->get(route('manajemen_admin', ['ukm_id' => $ukm->id]));
        $response->assertStatus(200);
        $response->assertSee($admin1->nama);
        $response->assertDontSee($admin2->nama);

        // Sort terbaru (admin2 memiliki last_login lebih baru daripada admin1)
        $responseTerbaru = $this->actingAs($this->superAdmin)->get(route('manajemen_admin', ['sort' => 'terbaru']));
        $responseTerbaru->assertStatus(200);

        // Sort terlama
        $responseTerlama = $this->actingAs($this->superAdmin)->get(route('manajemen_admin', ['sort' => 'terlama']));
        $responseTerlama->assertStatus(200);
    }

    public function test_admin_ukm_tanpa_ukm_tidak_bisa_login(): void
    {
        $admin = Pengguna::create([
            'nama' => 'Admin Tanpa UKM',
            'email' => 'tanpaukm_' . uniqid() . '@test.com',
            'password_hash' => Hash::make('password123'),
            'aktif' => true,
            'role_id' => 2,
            'tampil' => true,
        ]);

        $response = $this->post(route('login.post'), [
            'email' => $admin->email,
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors([
            'email' => 'akun anda belum punya ukm silahkan hubungi admin aplikasi',
        ]);
        $this->assertGuest();
    }
}
