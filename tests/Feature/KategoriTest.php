<?php

namespace Tests\Feature;

use App\Models\Alat;
use App\Models\Kategori;
use App\Models\Pengguna;
use App\Models\Ukm;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class KategoriTest extends TestCase
{
    use DatabaseTransactions;

    protected Pengguna $superAdmin;
    protected Ukm $testUkm;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdmin = Pengguna::firstOrCreate(
            ['email' => 'superadmin_kategori_test@polines.ac.id'],
            [
                'nama' => 'Super Admin Test',
                'password_hash' => Hash::make('password123'),
                'aktif' => true,
                'role_id' => 1,
                'tampil' => true,
            ]
        );

        $this->testUkm = Ukm::firstOrCreate(
            ['nama_ukm' => 'UKM Uji Kategori ' . uniqid()],
            [
                'lokasi' => 'Gedung Uji',
                'aktif' => true,
            ]
        );
    }

    public function test_index_renders_successfully_with_pagination(): void
    {
        $response = $this->actingAs($this->superAdmin)->get(route('kategori.index'));

        $response->assertStatus(200);
        $response->assertSee('Kategori Alat');
        $response->assertSee('Menampilkan');
    }

    public function test_index_search_by_kategori_nama(): void
    {
        $uniqueName = 'KategoriUnikNama_' . uniqid();
        Kategori::create([
            'nama' => $uniqueName,
            'deskripsi' => 'Deskripsi biasa',
            'aktif' => true,
        ]);

        $response = $this->actingAs($this->superAdmin)->get(route('kategori.index', ['search' => $uniqueName]));

        $response->assertStatus(200);
        $response->assertSee($uniqueName);
    }

    public function test_index_search_by_kategori_deskripsi(): void
    {
        $uniqueDesc = 'DeskripsiKategoriUnik_' . uniqid();
        $kategori = Kategori::create([
            'nama' => 'KategoriDesc_' . uniqid(),
            'deskripsi' => $uniqueDesc,
            'aktif' => true,
        ]);

        $response = $this->actingAs($this->superAdmin)->get(route('kategori.index', ['search' => $uniqueDesc]));

        $response->assertStatus(200);
        $response->assertSee($kategori->nama);
    }

    public function test_index_search_by_alat_nama(): void
    {
        $uniqueAlat = 'AlatKhusus_' . uniqid();
        $kategori = Kategori::create([
            'nama' => 'KategoriAlat_' . uniqid(),
            'deskripsi' => 'Deskripsi',
            'aktif' => true,
        ]);

        Alat::create([
            'ukm_id' => $this->testUkm->id,
            'kategori_id' => $kategori->id,
            'nama_alat' => $uniqueAlat,
            'aktif' => true,
        ]);

        $response = $this->actingAs($this->superAdmin)->get(route('kategori.index', ['search' => $uniqueAlat]));

        $response->assertStatus(200);
        $response->assertSee($kategori->nama);
        $response->assertSee($uniqueAlat);
    }

    public function test_store_creates_kategori_successfully(): void
    {
        $nama = 'Kategori Baru ' . uniqid();
        $response = $this->actingAs($this->superAdmin)->post(route('kategori.store'), [
            'nama' => $nama,
            'deskripsi' => 'Deskripsi Kategori Baru',
        ]);

        $response->assertRedirect(route('kategori.create'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('kategori', [
            'nama' => $nama,
            'deskripsi' => 'Deskripsi Kategori Baru',
            'aktif' => true,
        ]);
    }

    public function test_store_validation_fails_when_nama_empty(): void
    {
        $response = $this->actingAs($this->superAdmin)->post(route('kategori.store'), [
            'nama' => '',
            'deskripsi' => 'Deskripsi saja',
        ]);

        $response->assertSessionHasErrors(['nama']);
    }

    public function test_store_validation_unique_case_insensitive(): void
    {
        $nama = 'Robotik ' . uniqid();
        Kategori::create([
            'nama' => $nama,
            'aktif' => true,
        ]);

        // Kirim huruf kecil semua
        $response = $this->actingAs($this->superAdmin)->post(route('kategori.store'), [
            'nama' => strtolower($nama),
            'deskripsi' => 'Duplikat beda case',
        ]);

        $response->assertSessionHasErrors(['nama']);
    }

    public function test_update_kategori_successfully(): void
    {
        $kategori = Kategori::create([
            'nama' => 'Sebelum Update ' . uniqid(),
            'deskripsi' => 'Deskripsi lama',
            'aktif' => true,
        ]);

        $newNama = 'Setelah Update ' . uniqid();
        $response = $this->actingAs($this->superAdmin)->put(route('kategori.update', $kategori->id), [
            'nama' => $newNama,
            'deskripsi' => 'Deskripsi baru',
        ]);

        $response->assertRedirect(route('kategori.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('kategori', [
            'id' => $kategori->id,
            'nama' => $newNama,
            'deskripsi' => 'Deskripsi baru',
        ]);
    }

    public function test_toggle_status_deactivate_sets_alat_kategori_id_to_null_and_preserves_other_kategori_alat(): void
    {
        $kategori1 = Kategori::create([
            'nama' => 'Kategori 1 ' . uniqid(),
            'aktif' => true,
        ]);

        $kategori2 = Kategori::create([
            'nama' => 'Kategori 2 ' . uniqid(),
            'aktif' => true,
        ]);

        $alat1 = Alat::create([
            'ukm_id' => $this->testUkm->id,
            'kategori_id' => $kategori1->id,
            'nama_alat' => 'Alat Kat 1 ' . uniqid(),
            'aktif' => true,
        ]);

        $alat2 = Alat::create([
            'ukm_id' => $this->testUkm->id,
            'kategori_id' => $kategori2->id,
            'nama_alat' => 'Alat Kat 2 ' . uniqid(),
            'aktif' => true,
        ]);

        // Toggle nonaktifkan kategori 1
        $response = $this->actingAs($this->superAdmin)->patch(route('kategori.status', $kategori1->id));

        $response->assertStatus(302);
        $response->assertSessionHas('success');

        // Kategori 1 sekarang nonaktif
        $this->assertFalse((bool) $kategori1->fresh()->aktif);

        // Alat milik kategori 1 menjadi NULL kategori_id, kolom aktif tetap true
        $alat1Fresh = $alat1->fresh();
        $this->assertNull($alat1Fresh->kategori_id);
        $this->assertTrue((bool) $alat1Fresh->aktif);

        // Alat milik kategori 2 TIDAK BERUBAH
        $alat2Fresh = $alat2->fresh();
        $this->assertEquals($kategori2->id, $alat2Fresh->kategori_id);
    }

    public function test_toggle_status_activate_does_not_restore_alat(): void
    {
        $kategori = Kategori::create([
            'nama' => 'Kategori Reaktif ' . uniqid(),
            'aktif' => false,
        ]);

        $alat = Alat::create([
            'ukm_id' => $this->testUkm->id,
            'kategori_id' => null,
            'nama_alat' => 'Alat Lepas ' . uniqid(),
            'aktif' => true,
        ]);

        // Aktifkan kembali kategori
        $response = $this->actingAs($this->superAdmin)->patch(route('kategori.status', $kategori->id));

        $response->assertStatus(302);
        $response->assertSessionHas('success');

        $this->assertTrue((bool) $kategori->fresh()->aktif);

        // Alat tetap null (tidak dikembalikan otomatis)
        $this->assertNull($alat->fresh()->kategori_id);
    }

    public function test_destroy_route_does_not_exist(): void
    {
        $kategori = Kategori::create([
            'nama' => 'Kategori No Delete ' . uniqid(),
            'aktif' => true,
        ]);

        $response = $this->actingAs($this->superAdmin)->delete('/kategori/' . $kategori->id);

        $this->assertTrue(in_array($response->getStatusCode(), [404, 405]));
    }

    public function test_not_found_returns_404(): void
    {
        $response = $this->actingAs($this->superAdmin)->get('/kategori/99999999/edit');

        $response->assertStatus(404);
    }
}

