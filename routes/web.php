<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AdminUkmController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\UkmController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PengaturanAdminApkController;

//  HALAMAN LOGIN UTAMA (URL: /) 
Route::get('/', function () {
    return view('login');
})->name('login');

Route::post('/', [LoginController::class, 'authenticate'])->name('login.post');

// Redirect (/login) ke (/) jika ada yang mengakses URL /login secara manual
Route::redirect('/login', '/');


// --- Route Authentication ---
Route::middleware(['auth'])->group(function () {

    // Admin Aplikasi
    Route::get('/dashboard_admin_apk', function () {
        return redirect()->route('manajemen_admin');
    })->name('dashboard_admin_apk');

    // CRUD Admin UKM
    Route::get('manajemen_admin', [AdminUkmController::class, 'index'])->name('manajemen_admin');
    Route::get('create_adminukm', [AdminUkmController::class, 'create'])->name('create_adminukm');
    Route::post('create_adminukm', [AdminUkmController::class, 'store'])->name('store_adminukm');
    Route::get('edit_adminukm/{id}', [AdminUkmController::class, 'edit'])->name('edit_adminukm');
    Route::put('edit_adminukm/{id}', [AdminUkmController::class, 'update'])->name('update_adminukm');
    Route::patch('adminukm/{id}/toggle-status', [AdminUkmController::class, 'toggleStatus'])->name('toggle_status_adminukm');
    Route::delete('adminukm/{id}', [AdminUkmController::class, 'destroy'])->name('destroy_adminukm');
    Route::post('adminukm/{id}/reset-password', [AdminUkmController::class, 'resetPassword'])->name('reset_password_adminukm');

    Route::get('manajemen_user', [MahasiswaController::class, 'index'])->name('manajemen_user');
    Route::get('create_mahasiswa', [MahasiswaController::class, 'create'])->name('create_mahasiswa');
    Route::post('/mahasiswa', [MahasiswaController::class, 'store'])->name('mahasiswa.store');
    Route::get('/mahasiswa/{id}/edit', [MahasiswaController::class, 'edit'])->name('mahasiswa.edit');
    Route::put('/mahasiswa/{id}', [MahasiswaController::class, 'update'])->name('mahasiswa.update');
    Route::patch('/mahasiswa/{id}/status', [MahasiswaController::class, 'toggleStatus'])->name('mahasiswa.status');
    Route::post('/mahasiswa/{id}/reset-password', [MahasiswaController::class, 'resetPassword'])->name('mahasiswa.reset_password');
    Route::delete('/mahasiswa/{id}', [MahasiswaController::class, 'destroy'])->name('mahasiswa.destroy');

    // Aliases jika diperlukan
    Route::get('/mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa.index');
    Route::get('/mahasiswa/create', [MahasiswaController::class, 'create'])->name('mahasiswa.create');

    // CRUD Master Data UKM
    Route::get('/ukm_masterdata', [UkmController::class, 'index'])->name('ukm.index');
    Route::get('/ukm-masterdata', [UkmController::class, 'index'])->name('ukm_masterdata');
    Route::get('/create_ukm', [UkmController::class, 'create'])->name('ukm.create');
    Route::get('/create-ukm', [UkmController::class, 'create'])->name('create_ukm');
    Route::post('/ukm', [UkmController::class, 'store'])->name('ukm.store');
    Route::get('/ukm/{id}/edit', [UkmController::class, 'edit'])->name('ukm.edit');
    Route::put('/ukm/{id}', [UkmController::class, 'update'])->name('ukm.update');
    Route::patch('/ukm/{id}/status', [UkmController::class, 'toggleStatus'])->name('ukm.status');

    // CRUD Master Data Kategori
    Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
    Route::get('kategori-list', [KategoriController::class, 'index'])->name('kategori');
    Route::get('/kategori/create', [KategoriController::class, 'create'])->name('kategori.create');
    Route::get('create_kategori', [KategoriController::class, 'create'])->name('create_kategori');
    Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
    Route::get('/kategori/{id}/edit', [KategoriController::class, 'edit'])->name('kategori.edit');
    Route::put('/kategori/{id}', [KategoriController::class, 'update'])->name('kategori.update');
    Route::patch('/kategori/{id}/status', [KategoriController::class, 'toggleStatus'])->name('kategori.status');

    Route::get('riwayat_peminjaman', function () {
        return view('admin_apk/riwayat_peminjaman');
    })->name('riwayat_peminjaman');

    Route::get('log_sistem', function () {
        return redirect()->route('riwayat_peminjaman');
    })->name('log_sistem');

    // Pengaturan Profil Admin Aplikasi
    Route::get('/pengaturan', [PengaturanAdminApkController::class, 'index'])->name('pengaturan.index');
    Route::put('/pengaturan/profil', [PengaturanAdminApkController::class, 'updateProfil'])->name('pengaturan.profil');
    Route::post('/pengaturan/foto', [PengaturanAdminApkController::class, 'updateFoto'])->name('pengaturan.foto');
    Route::put('/pengaturan/password', [PengaturanAdminApkController::class, 'updatePassword'])->name('pengaturan.password');

    // Alias routes for backwards compatibility
    Route::get('pengaturan_admin_apk', [PengaturanAdminApkController::class, 'index'])->name('pengaturan_admin_apk');
    Route::match(['post', 'put'], 'pengaturan_admin_apk/profil', [PengaturanAdminApkController::class, 'updateProfil'])->name('pengaturan_admin_apk.update_profil');
    Route::post('pengaturan_admin_apk/foto', [PengaturanAdminApkController::class, 'updateFoto'])->name('pengaturan_admin_apk.update_foto');
    Route::match(['post', 'put'], 'pengaturan_admin_apk/password', [PengaturanAdminApkController::class, 'updatePassword'])->name('pengaturan_admin_apk.update_password');



    // Admin UKM
   Route::get('/dashboard_admin_ukm', function () {
        return view('admin_ukm/dashboard_admin_ukm');
    })->name('dashboard_admin_ukm');

    Route::get('/approval_page', function () {
        return redirect()->route('dashboard_admin_ukm');
    })->name('approval_page');

    Route::get('peminjaman_aktif', function () {
        return view('admin_ukm/peminjaman_aktif');
    })->name('peminjaman_aktif');

    // Manajemen Inventaris & Form Tambah Barang
    Route::get('manajemen_inventaris', function () {
        return view('admin_ukm/manajemen_inventaris');
    })->name('manajemen_inventaris');

    Route::get('/form_tambah_barang', function () {
        return view('admin_ukm/form_tambah_barang');
    })->name('form_tambah_barang');

    // Profil UKM & Form Edit Profile
    Route::get('profil_ukm', function () {
        $ukm = (object) [
            'id' => 1,
            'nama' => 'UKM Fotografi & Videografi',
            'lokasi' => 'Gedung PKM Lt. 2, Ruang 204',
            'lokasi_sekretariat' => 'Gedung PKM Lt. 2, Kampus Terpadu',
            'status' => 'Aktif',
            'deskripsi' => "Unit Kegiatan Mahasiswa Fotografi dan Videografi adalah wadah bagi mahasiswa yang berminat mengembangkan kreativitas, teknik, dan estetika di bidang fotografi dan videografi digital maupun analog.\n\nInventaris alat ini diperuntukkan untuk kegiatan operasional, liputan kampus, karya mandiri anggota aktif, serta pameran tahunan.",
            'foto_sampul' => null,
            'logo' => null,
            'dosenPembina' => (object) [
                'nama' => 'Dr. Ir. Hendra Prasetyo, M.T.',
                'nip' => '19820315 200812 1 002',
                'fakultas' => 'Fakultas Ilmu Komputer',
            ],
        ];

        $ukmList = [
            (object) ['id' => 1, 'nama' => 'UKM Fotografi & Videografi'],
            (object) ['id' => 2, 'nama' => 'UKM Musik & Band'],
            (object) ['id' => 3, 'nama' => 'UKM Robotika'],
        ];

        $periode = (object) ['label' => '2026/2027 Gasal'];
        $pendingCount = 3;
        $totalAset = 48;

        return view('admin_ukm/profil_ukm', compact('ukm', 'ukmList', 'periode', 'pendingCount', 'totalAset'));
    })->name('profil_ukm');

    Route::get('/edit_profile', function () {
        return view('admin_ukm/edit_profile');
    })->name('edit_profile');

    // Route Aliases untuk kompatibilitas Admin UKM
    Route::get('/admin-ukm/approval', function () {
        return redirect()->route('dashboard_admin_ukm');
    })->name('admin-ukm.approval.index');

    Route::get('/admin-ukm/peminjaman', function () {
        return redirect()->route('peminjaman_aktif');
    })->name('admin-ukm.peminjaman.index');

    Route::get('/admin-ukm/inventaris', function () {
        return redirect()->route('manajemen_inventaris');
    })->name('admin-ukm.inventaris.index');

    Route::get('/admin-ukm/profil', function () {
        return redirect()->route('profil_ukm');
    })->name('admin-ukm.profil.show');


//  Logout 
Route::post('/logout', function () {
    Auth::logout();

    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/');
})->name('logout');
});