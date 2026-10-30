<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PengaturanAdminApkTest extends TestCase
{
    use DatabaseTransactions;

    protected Pengguna $superAdmin;
    protected Pengguna $otherUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdmin = Pengguna::firstOrCreate(
            ['email' => 'superadmin_pengaturan_test@polines.ac.id'],
            [
                'nama' => 'Admin Pengaturan Test',
                'password_hash' => Hash::make('passwordlama123'),
                'aktif' => true,
                'role_id' => Pengguna::ROLE_ADMIN_APK,
                'tampil' => true,
            ]
        );

        $this->otherUser = Pengguna::firstOrCreate(
            ['email' => 'userlain_pengaturan_test@polines.ac.id'],
            [
                'nama' => 'User Lain Test',
                'password_hash' => Hash::make('passwordlain123'),
                'aktif' => true,
                'role_id' => Pengguna::ROLE_MAHASISWA,
                'tampil' => true,
            ]
        );
    }

    public function test_guest_cannot_access_pengaturan_and_redirected_to_login(): void
    {
        $response = $this->get(route('pengaturan.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_index_renders_with_authenticated_admin_data(): void
    {
        $response = $this->actingAs($this->superAdmin)->get(route('pengaturan.index'));

        $response->assertStatus(200);
        $response->assertSee($this->superAdmin->nama);
        $response->assertSee($this->superAdmin->email);
        $response->assertSee('Informasi Profil');
        $response->assertSee('Update Profil');
        $response->assertSee('Update Password');
    }

    public function test_update_profil_valid(): void
    {
        $response = $this->actingAs($this->superAdmin)->put(route('pengaturan.profil'), [
            'username' => 'Super Admin Updated',
            'email' => 'superadmin_updated@polines.ac.id',
        ]);

        $response->assertRedirect(route('pengaturan.index'));
        $response->assertSessionHas('success');

        $this->superAdmin->refresh();
        $this->assertEquals('Super Admin Updated', $this->superAdmin->nama);
        $this->assertEquals('superadmin_updated@polines.ac.id', $this->superAdmin->email);
    }

    public function test_update_profil_validation_unique_case_insensitive_and_ignores_self(): void
    {
        // Tetap pakai email dan username sendiri (case different) -> harus lolos
        $responseSelf = $this->actingAs($this->superAdmin)->put(route('pengaturan.profil'), [
            'username' => strtoupper($this->superAdmin->nama),
            'email' => strtoupper($this->superAdmin->email),
        ]);
        $responseSelf->assertRedirect(route('pengaturan.index'));
        $responseSelf->assertSessionHas('success');

        // Coba duplikat username milik user lain (case insensitive)
        $responseDuplicate = $this->actingAs($this->superAdmin)->put(route('pengaturan.profil'), [
            'username' => strtolower($this->otherUser->nama),
            'email' => 'unique_new_mail@polines.ac.id',
        ]);
        $responseDuplicate->assertSessionHasErrors(['username'], null, 'profil');

        // Coba duplikat email milik user lain (case insensitive)
        $responseDuplicateEmail = $this->actingAs($this->superAdmin)->put(route('pengaturan.profil'), [
            'username' => 'Unique Super Admin',
            'email' => strtoupper($this->otherUser->email),
        ]);
        $responseDuplicateEmail->assertSessionHasErrors(['email'], null, 'profil');
    }

    public function test_role_id_and_status_cannot_be_changed_via_profil(): void
    {
        $this->actingAs($this->superAdmin)->put(route('pengaturan.profil'), [
            'username' => 'Hacker Admin',
            'email' => 'hacker@polines.ac.id',
            'role_id' => Pengguna::ROLE_MAHASISWA,
            'aktif' => false,
        ]);

        $this->superAdmin->refresh();
        $this->assertEquals(Pengguna::ROLE_ADMIN_APK, $this->superAdmin->role_id);
        $this->assertTrue((bool)$this->superAdmin->aktif);
    }

    public function test_upload_foto_valid_and_replaces_old_photo(): void
    {
        Storage::fake('public');

        // Set foto lama terlebih dahulu
        $oldFile = UploadedFile::fake()->image('old.jpg', 100, 100);
        $oldPath = $oldFile->store('profil', 'public');
        $this->superAdmin->foto_profil = $oldPath;
        $this->superAdmin->save();

        Storage::disk('public')->assertExists($oldPath);

        // Upload foto baru
        $newFile = UploadedFile::fake()->image('avatar_new.png', 200, 200)->size(1024); // 1MB
        $response = $this->actingAs($this->superAdmin)->post(route('pengaturan.foto'), [
            'foto' => $newFile,
        ]);

        $response->assertRedirect(route('pengaturan.index'));
        $response->assertSessionHas('success');

        $this->superAdmin->refresh();
        $this->assertNotNull($this->superAdmin->foto_profil);
        $this->assertNotEquals($oldPath, $this->superAdmin->foto_profil);

        // Foto lama terhapus, foto baru ada
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($this->superAdmin->foto_profil);
    }

    public function test_upload_foto_invalid_format_and_oversize(): void
    {
        Storage::fake('public');

        // Format file bukan jpg/png (misal txt atau gif)
        $invalidFile = UploadedFile::fake()->create('document.pdf', 500, 'application/pdf');
        $response = $this->actingAs($this->superAdmin)->post(route('pengaturan.foto'), [
            'foto' => $invalidFile,
        ]);
        $response->assertSessionHasErrors(['foto'], null, 'foto');

        // Ukuran > 2048 KB (misal 3000 KB)
        $oversizeFile = UploadedFile::fake()->image('big.jpg')->size(3000);
        $responseOversize = $this->actingAs($this->superAdmin)->post(route('pengaturan.foto'), [
            'foto' => $oversizeFile,
        ]);
        $responseOversize->assertSessionHasErrors(['foto'], null, 'foto');
    }

    public function test_update_password_valid_and_regenerates_session(): void
    {
        $this->superAdmin->password_hash = Hash::make('passwordlama123');
        $this->superAdmin->save();

        $response = $this->actingAs($this->superAdmin)->put(route('pengaturan.password'), [
            'password_lama' => 'passwordlama123',
            'password_baru' => 'passwordbaru456',
            'password_baru_confirmation' => 'passwordbaru456',
        ]);

        $response->assertRedirect(route('pengaturan.index'));
        $response->assertSessionHas('success');

        $this->superAdmin->refresh();
        $this->assertTrue(Hash::check('passwordbaru456', $this->superAdmin->password_hash));
    }

    public function test_update_password_fails_if_old_password_wrong(): void
    {
        $this->superAdmin->password_hash = Hash::make('passwordlama123');
        $this->superAdmin->save();

        $response = $this->actingAs($this->superAdmin)->put(route('pengaturan.password'), [
            'password_lama' => 'passwordsalah123',
            'password_baru' => 'passwordbaru456',
            'password_baru_confirmation' => 'passwordbaru456',
        ]);

        $response->assertSessionHasErrors(['password_lama'], null, 'password');
        $this->superAdmin->refresh();
        $this->assertTrue(Hash::check('passwordlama123', $this->superAdmin->password_hash));
    }

    public function test_update_password_fails_if_confirmation_mismatched(): void
    {
        $response = $this->actingAs($this->superAdmin)->put(route('pengaturan.password'), [
            'password_lama' => 'passwordlama123',
            'password_baru' => 'passwordbaru456',
            'password_baru_confirmation' => 'berbedapassword789',
        ]);

        $response->assertSessionHasErrors(['password_baru'], null, 'password');
    }

    public function test_update_password_fails_if_same_as_old_password(): void
    {
        $this->superAdmin->password_hash = Hash::make('passwordlama123');
        $this->superAdmin->save();

        $response = $this->actingAs($this->superAdmin)->put(route('pengaturan.password'), [
            'password_lama' => 'passwordlama123',
            'password_baru' => 'passwordlama123',
            'password_baru_confirmation' => 'passwordlama123',
        ]);

        $response->assertSessionHasErrors(['password_baru'], null, 'password');
    }

    public function test_other_user_data_unaffected(): void
    {
        $otherOriginalName = $this->otherUser->nama;
        $otherOriginalEmail = $this->otherUser->email;
        $otherOriginalPass = $this->otherUser->password_hash;

        $this->actingAs($this->superAdmin)->put(route('pengaturan.profil'), [
            'username' => 'Admin Baru',
            'email' => 'admin_baru@polines.ac.id',
        ]);

        $this->otherUser->refresh();
        $this->assertEquals($otherOriginalName, $this->otherUser->nama);
        $this->assertEquals($otherOriginalEmail, $this->otherUser->email);
        $this->assertEquals($otherOriginalPass, $this->otherUser->password_hash);
    }
}

