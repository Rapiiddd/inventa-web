<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MahasiswaTest extends TestCase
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
                'nama'          => 'Admin Test',
                'password_hash' => Hash::make('password123'),
                'aktif'         => true,
                'role_id'       => Pengguna::ROLE_ADMIN_APK,
                'tampil'        => true,
            ]
        );
    }

    public function test_akses_halaman_daftar_mahasiswa(): void
    {
        $response = $this->actingAs($this->superAdmin)->get(route('manajemen_user'));

        $response->assertStatus(200);
        $response->assertSee('Manajemen Akun Mahasiswa');
        $response->assertSee('Total Akun Mahasiswa');
        $response->assertSee('Menampilkan');
    }

    public function test_filter_search_dan_sort_mahasiswa(): void
    {
        $uniqueNim = 'NIM' . rand(10000, 99999);
        $mhs = Pengguna::create([
            'nama'          => 'Mahasiswa Khusus Test Search',
            'nim'           => $uniqueNim,
            'email'         => 'khusus_' . uniqid() . '@mhs.polines.ac.id',
            'password_hash' => Hash::make('password123'),
            'aktif'         => true,
            'role_id'       => Pengguna::ROLE_MAHASISWA,
            'tampil'        => true,
        ]);

        // Search nama
        $res1 = $this->actingAs($this->superAdmin)->get(route('manajemen_user', ['search' => 'Mahasiswa Khusus Test Search']));
        $res1->assertStatus(200);
        $res1->assertSee('Mahasiswa Khusus Test Search');

        // Search NIM
        $res2 = $this->actingAs($this->superAdmin)->get(route('manajemen_user', ['search' => $uniqueNim]));
        $res2->assertStatus(200);
        $res2->assertSee('Mahasiswa Khusus Test Search');

        // Filter status
        $res3 = $this->actingAs($this->superAdmin)->get(route('manajemen_user', ['status' => 'aktif']));
        $res3->assertStatus(200);

        // Sort nama
        $res4 = $this->actingAs($this->superAdmin)->get(route('manajemen_user', ['sort' => 'nama_asc']));
        $res4->assertStatus(200);
    }

    public function test_paginasi_5_per_halaman(): void
    {
        $response = $this->actingAs($this->superAdmin)->get(route('manajemen_user'));
        $response->assertStatus(200);
        $this->assertLessThanOrEqual(5, $response->viewData('mahasiswas')->count());
    }

    public function test_tambah_mahasiswa_valid(): void
    {
        Storage::fake('public');
        $file = UploadedFile::fake()->image('profile.jpg');
        $nim = '3.34.' . rand(10, 99) . '.' . rand(100, 999);
        $email = 'mhsbaru_' . uniqid() . '@mhs.polines.ac.id';

        $response = $this->actingAs($this->superAdmin)->post(route('mahasiswa.store'), [
            'nama'                  => 'Mahasiswa Baru Valid',
            'nim'                   => $nim,
            'email'                 => $email,
            'password'              => 'password123',
            'password_confirmation' => 'password123',
            'no_hp'                 => '081299998888',
            'foto_profil'           => $file,
        ]);

        $response->assertRedirect(route('mahasiswa.create'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('pengguna', [
            'nama'    => 'Mahasiswa Baru Valid',
            'nim'     => $nim,
            'email'   => $email,
            'role_id' => Pengguna::ROLE_MAHASISWA,
            'aktif'   => true,
            'tampil'  => true,
        ]);
    }

    public function test_tambah_mahasiswa_invalid_gagal_validasi(): void
    {
        $response = $this->actingAs($this->superAdmin)->post(route('mahasiswa.store'), [
            'nama'                  => '',
            'email'                 => 'bukan-email',
            'password'              => '123',
            'password_confirmation' => '456',
        ]);

        $response->assertSessionHasErrors(['nama', 'email', 'password']);
    }

    public function test_ubah_mahasiswa_sukses_dan_unique_abaikan_diri_sendiri(): void
    {
        $nim = '3.34.' . rand(10, 99) . '.' . rand(100, 999);
        $email = 'mhsedit_' . uniqid() . '@mhs.polines.ac.id';

        $mhs = Pengguna::create([
            'nama'          => 'Mahasiswa Awal',
            'nim'           => $nim,
            'email'         => $email,
            'password_hash' => Hash::make('password123'),
            'aktif'         => true,
            'role_id'       => Pengguna::ROLE_MAHASISWA,
            'tampil'        => true,
        ]);

        $response = $this->actingAs($this->superAdmin)->put(route('mahasiswa.update', $mhs->id), [
            'nama'  => 'Mahasiswa Terupdate',
            'nim'   => $nim, // tetap sama, harus lolos unique rule
            'email' => $email, // tetap sama, harus lolos unique rule
            'no_hp' => '089988776655',
        ]);

        $response->assertRedirect(route('mahasiswa.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('pengguna', [
            'id'    => $mhs->id,
            'nama'  => 'Mahasiswa Terupdate',
            'no_hp' => '089988776655',
        ]);
    }

    public function test_toggle_status_mahasiswa(): void
    {
        $mhs = Pengguna::create([
            'nama'          => 'Mahasiswa Toggle',
            'nim'           => 'NIM' . rand(10000, 99999),
            'email'         => 'mhstoggle_' . uniqid() . '@mhs.polines.ac.id',
            'password_hash' => Hash::make('password123'),
            'aktif'         => true,
            'role_id'       => Pengguna::ROLE_MAHASISWA,
            'tampil'        => true,
        ]);

        $response = $this->actingAs($this->superAdmin)->patch(route('mahasiswa.status', $mhs->id));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('pengguna', [
            'id'    => $mhs->id,
            'aktif' => false,
        ]);
    }

    public function test_hapus_mahasiswa_set_tampil_false_dan_tidak_muncul_di_daftar(): void
    {
        $mhs = Pengguna::create([
            'nama'          => 'Mahasiswa Hapus Test',
            'nim'           => 'NIM' . rand(10000, 99999),
            'email'         => 'mhshapus_' . uniqid() . '@mhs.polines.ac.id',
            'password_hash' => Hash::make('password123'),
            'aktif'         => true,
            'role_id'       => Pengguna::ROLE_MAHASISWA,
            'tampil'        => true,
        ]);

        $response = $this->actingAs($this->superAdmin)->delete(route('mahasiswa.destroy', $mhs->id));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('pengguna', [
            'id'     => $mhs->id,
            'tampil' => false,
        ]);

        // Tidak muncul di daftar
        $listRes = $this->actingAs($this->superAdmin)->get(route('manajemen_user', ['search' => 'Mahasiswa Hapus Test']));
        $listRes->assertDontSee($mhs->email);
    }

    public function test_reset_password_mahasiswa(): void
    {
        $mhs = Pengguna::create([
            'nama'          => 'Mahasiswa Reset Test',
            'nim'           => 'NIM' . rand(10000, 99999),
            'email'         => 'mhsreset_' . uniqid() . '@mhs.polines.ac.id',
            'password_hash' => Hash::make('oldpassword123'),
            'aktif'         => true,
            'role_id'       => Pengguna::ROLE_MAHASISWA,
            'tampil'        => true,
        ]);

        $response = $this->actingAs($this->superAdmin)->post(route('mahasiswa.reset_password', $mhs->id));
        $response->assertSessionHas('reset_password_value');

        $mhs->refresh();
        $this->assertFalse(Hash::check('oldpassword123', $mhs->password_hash));
    }

    public function test_id_role_lain_returns_404(): void
    {
        // Admin UKM (role_id = 2)
        $adminUkm = Pengguna::create([
            'nama'          => 'Admin Bukan Mahasiswa',
            'email'         => 'adminukm_' . uniqid() . '@polines.ac.id',
            'password_hash' => Hash::make('password123'),
            'aktif'         => true,
            'role_id'       => Pengguna::ROLE_ADMIN_UKM,
            'tampil'        => true,
        ]);

        $response = $this->actingAs($this->superAdmin)->get(route('mahasiswa.edit', $adminUkm->id));
        $response->assertStatus(404);
    }

    public function test_login_ditolak_untuk_akun_nonaktif_atau_tampil_false(): void
    {
        // Nonaktif
        $nonaktif = Pengguna::create([
            'nama'          => 'Akun Nonaktif',
            'email'         => 'nonaktif_' . uniqid() . '@test.com',
            'password_hash' => Hash::make('password123'),
            'aktif'         => false,
            'role_id'       => Pengguna::ROLE_ADMIN_APK,
            'tampil'        => true,
        ]);

        $res1 = $this->post(route('login.post'), [
            'email'    => $nonaktif->email,
            'password' => 'password123',
        ]);
        $res1->assertSessionHasErrors('email');

        // Tampil false
        $hidden = Pengguna::create([
            'nama'          => 'Akun Hidden',
            'email'         => 'hidden_' . uniqid() . '@test.com',
            'password_hash' => Hash::make('password123'),
            'aktif'         => true,
            'role_id'       => Pengguna::ROLE_ADMIN_APK,
            'tampil'        => false,
        ]);

        $res2 = $this->post(route('login.post'), [
            'email'    => $hidden->email,
            'password' => 'password123',
        ]);
        $res2->assertSessionHasErrors('email');
    }
}

