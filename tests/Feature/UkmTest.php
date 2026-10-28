<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use App\Models\Ukm;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UkmTest extends TestCase
{
    use DatabaseTransactions;

    protected Pengguna $superAdmin;
    protected Pengguna $availableAdmin;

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

        // Siapkan admin UKM yang belum ditugaskan ke UKM manapun
        $this->availableAdmin = Pengguna::create([
            'nama' => 'Admin Tersedia ' . uniqid(),
            'email' => 'admin_avail_' . uniqid() . '@polines.ac.id',
            'password_hash' => Hash::make('password123'),
            'aktif' => true,
            'role_id' => 2,
            'tampil' => true,
        ]);
    }

    public function test_index_can_be_rendered_with_cards_and_pagination(): void
    {
        $response = $this->actingAs($this->superAdmin)->get(route('ukm.index'));

        $response->assertStatus(200);
        $response->assertSee('Master Data UKM');
        $response->assertSee('Admin UKM');
        $response->assertSee('User Mahasiswa');
        $response->assertSee('Total Alat');
        $response->assertSee('Total UKM');
        $response->assertSee('Menampilkan');
    }

    public function test_index_search_filter_and_combinations(): void
    {
        // 1. Search nama_ukm
        $response = $this->actingAs($this->superAdmin)->get(route('ukm.index', [
            'search' => 'Fotografi',
        ]));
        $response->assertStatus(200);
        $response->assertSee('Fotografi');

        // 2. Filter status_admin = aktif
        $response = $this->actingAs($this->superAdmin)->get(route('ukm.index', [
            'status_admin' => 'aktif',
        ]));
        $response->assertStatus(200);

        // 3. Filter status_admin = belum_ada
        $response = $this->actingAs($this->superAdmin)->get(route('ukm.index', [
            'status_admin' => 'belum_ada',
        ]));
        $response->assertStatus(200);

        // 4. Filter status_ukm = aktif
        $response = $this->actingAs($this->superAdmin)->get(route('ukm.index', [
            'status_ukm' => 'aktif',
        ]));
        $response->assertStatus(200);

        // 5. Kombinasi search + status_admin + status_ukm
        $response = $this->actingAs($this->superAdmin)->get(route('ukm.index', [
            'search' => 'UKM',
            'status_admin' => 'aktif',
            'status_ukm' => 'aktif',
        ]));
        $response->assertStatus(200);
    }

    public function test_store_ukm_valid(): void
    {
        Storage::fake('public');
        $file = UploadedFile::fake()->image('logo_ukm.png');
        $uniqueName = 'UKM Teater Test ' . uniqid();
        $uniqueEmail = 'teater_' . uniqid() . '@polines.ac.id';

        $response = $this->actingAs($this->superAdmin)->post(route('ukm.store'), [
            'nama_ukm' => $uniqueName,
            'email_ukm' => $uniqueEmail,
            'no_telepon' => '081233445566',
            'lokasi' => 'Gedung Kesenian',
            'admin_id' => $this->availableAdmin->id,
            'logo' => $file,
        ]);

        $response->assertRedirect(route('ukm.create'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('ukm', [
            'nama_ukm' => $uniqueName,
            'email_ukm' => $uniqueEmail,
            'admin_id' => $this->availableAdmin->id,
            'aktif' => true,
        ]);

        $ukm = Ukm::where('nama_ukm', $uniqueName)->first();
        $this->assertNotNull($ukm->logo);
        Storage::disk('public')->assertExists($ukm->logo);
    }

    public function test_store_ukm_invalid_fails_validation(): void
    {
        $response = $this->actingAs($this->superAdmin)->post(route('ukm.store'), [
            'nama_ukm' => '',
            'email_ukm' => 'not-an-email',
        ]);

        $response->assertSessionHasErrors(['nama_ukm', 'email_ukm']);
    }

    public function test_store_ukm_unique_nama_and_email(): void
    {
        $existing = Ukm::first();
        $this->assertNotNull($existing);

        $response = $this->actingAs($this->superAdmin)->post(route('ukm.store'), [
            'nama_ukm' => $existing->nama_ukm,
            'email_ukm' => $existing->email_ukm,
        ]);

        $response->assertSessionHasErrors(['nama_ukm', 'email_ukm']);
    }

    public function test_admin_cannot_be_assigned_to_two_ukms(): void
    {
        // Cari UKM yang sudah memiliki admin
        $ukmWithAdmin = Ukm::whereNotNull('admin_id')->first();
        $this->assertNotNull($ukmWithAdmin);

        $response = $this->actingAs($this->superAdmin)->post(route('ukm.store'), [
            'nama_ukm' => 'UKM Percobaan Duplikat Admin ' . uniqid(),
            'email_ukm' => 'percobaan_admin_' . uniqid() . '@polines.ac.id',
            'admin_id' => $ukmWithAdmin->admin_id,
        ]);

        $response->assertSessionHasErrors(['admin_id']);
    }

    public function test_update_ukm_and_replace_logo(): void
    {
        Storage::fake('public');
        $oldLogo = UploadedFile::fake()->image('old_logo.png');
        $name = 'UKM Bahasa Asing ' . uniqid();
        $email = 'bahasa_' . uniqid() . '@polines.ac.id';

        $ukm = Ukm::create([
            'nama_ukm' => $name,
            'email_ukm' => $email,
            'no_telepon' => '0812999911',
            'lokasi' => 'Gedung AB Lt. 1',
            'admin_id' => null,
            'logo' => $oldLogo->store('ukm', 'public'),
            'aktif' => true,
        ]);

        $oldLogoPath = $ukm->logo;
        Storage::disk('public')->assertExists($oldLogoPath);

        $newLogo = UploadedFile::fake()->image('new_logo.png');

        $response = $this->actingAs($this->superAdmin)->put(route('ukm.update', $ukm->id), [
            'nama_ukm' => $name . ' Updated',
            'email_ukm' => $email, // unique abaikan id sendiri
            'no_telepon' => '0812999922',
            'lokasi' => 'Gedung AB Lt. 2',
            'admin_id' => null,
            'logo' => $newLogo,
        ]);

        $response->assertRedirect(route('ukm.index'));
        $response->assertSessionHas('success');

        $ukm->refresh();
        $this->assertEquals($name . ' Updated', $ukm->nama_ukm);
        // Logo lama terhapus, logo baru tersimpan
        Storage::disk('public')->assertMissing($oldLogoPath);
        Storage::disk('public')->assertExists($ukm->logo);
    }

    public function test_toggle_status_ukm_success(): void
    {
        $ukm = Ukm::create([
            'nama_ukm' => 'UKM Catur ' . uniqid(),
            'email_ukm' => 'catur_' . uniqid() . '@polines.ac.id',
            'aktif' => true,
        ]);

        // Toggle ke nonaktif
        $response = $this->actingAs($this->superAdmin)->patch(route('ukm.status', $ukm->id));
        $response->assertSessionHas('success');

        $ukm->refresh();
        $this->assertFalse($ukm->aktif);

        // Toggle kembali ke aktif
        $response = $this->actingAs($this->superAdmin)->patch(route('ukm.status', $ukm->id));
        $response->assertSessionHas('success');

        $ukm->refresh();
        $this->assertTrue($ukm->aktif);
    }

    public function test_toggle_status_ukm_rejected_when_active_loans_exist(): void
    {
        // Buat tabel peminjaman sementara jika belum ada untuk menguji penolakan
        $createdTable = false;
        if (!Schema::hasTable('peminjaman')) {
            Schema::create('peminjaman', function (Blueprint $table) {
                $table->id();
                $table->integer('ukm_id');
                $table->string('status');
                $table->timestamps();
            });
            $createdTable = true;
        }

        $ukm = Ukm::create([
            'nama_ukm' => 'UKM Peminjaman Aktif ' . uniqid(),
            'email_ukm' => 'pinjam_' . uniqid() . '@polines.ac.id',
            'aktif' => true,
        ]);

        // Sisipkan peminjaman aktif
        DB::table('peminjaman')->insert([
            'ukm_id' => $ukm->id,
            'status' => 'aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->actingAs($this->superAdmin)->patch(route('ukm.status', $ukm->id));
        $response->assertSessionHas('error', 'UKM masih memiliki peminjaman yang belum selesai.');

        $ukm->refresh();
        // Tetap aktif
        $this->assertTrue($ukm->aktif);

        // Bersihkan tabel peminjaman test jika tadi dibuat
        if ($createdTable) {
            Schema::dropIfExists('peminjaman');
        }
    }

    public function test_destroy_route_does_not_exist(): void
    {
        $response = $this->actingAs($this->superAdmin)->delete('/ukm/1');
        $this->assertTrue(in_array($response->status(), [404, 405]));
    }

    public function test_not_found_returns_404(): void
    {
        $response = $this->actingAs($this->superAdmin)->get('/ukm/999999/edit');
        $response->assertStatus(404);

        $response = $this->actingAs($this->superAdmin)->put('/ukm/999999', [
            'nama_ukm' => 'UKM Tak Ada',
            'email_ukm' => 'none@test.com',
        ]);
        $response->assertStatus(404);
    }
}

