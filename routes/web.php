<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;

//  HALAMAN LOGIN UTAMA (URL: /) 
Route::get('/', function () {
    return view('login');
})->name('login');

Route::post('/', [LoginController::class, 'authenticate'])->name('login.post');

// Redirect (/login) ke (/) jika ada yang mengakses URL() /login) secara manual
Route::redirect('/login', '/');


// --- Route Authentication ---
Route::middleware(['auth'])->group(function () {

    // Admin Aplikasi
    Route::get('/dashboard_admin_apk', function () {
        return redirect()->route('manajemen_admin');
    })->name('dashboard_admin_apk');

    Route::get('manajemen_admin', function () {
        return view('admin_apk/manajemen_admin');
    })->name('manajemen_admin');

    Route::get('create_adminukm', function () {
        return view('admin_apk/create_adminukm');
    })->name('create_adminukm');

    Route::get('manajemen_user', function () {
        return view('admin_apk/manajemen_user');
    })->name('manajemen_user');

    Route::get('ukm_masterdata', function () {
        return view('admin_apk/ukm_masterdata');
    })->name('ukm_masterdata');

    Route::get('kategori', function () {
        return view('admin_apk/kategori');
    })->name('kategori');

    Route::get('riwayat_peminjaman', function () {
        return view('admin_apk/riwayat_peminjaman');
    })->name('riwayat_peminjaman');

    Route::get('log_sistem', function () {
        return redirect()->route('riwayat_peminjaman');
    })->name('log_sistem');

    Route::get('pengaturan_admin_apk', function () {
        return view('admin_apk/pengaturan_admin_apk');
    })->name('pengaturan_admin_apk');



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

    Route::get('manajemen_inventaris', function () {
        return view('admin_ukm/manajemen_inventaris');
    })->name('manajemen_inventaris');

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
});


//  Logout 
Route::post('/logout', function () {
    Auth::logout();

    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/');
})->name('logout');