<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AdminUkmController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\UkmController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PengaturanAdminApkController;
use App\Http\Controllers\DashboardAdminUkmController;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\ProfilUkmController;
use App\Http\Controllers\RiwayatPeminjamanController;

// HALAMAN LOGIN UTAMA (URL: /) 
Route::get('/', function () {
    return view('login');
})->name('login');

Route::post('/', [LoginController::class, 'authenticate'])->name('login.post');
Route::post('/lupa-password', [LoginController::class, 'forgotPassword'])->name('password.forgot');

// Redirect (/login) ke (/) jika ada yang mengakses URL /login secara manual
Route::redirect('/login', '/');

// Fallback penyajian file storage publik apabila symlink public/storage belum tersedia
Route::get('/storage/{path}', [\App\Http\Controllers\Api\MediaController::class, 'show'])->where('path', '.*');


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

    Route::get('riwayat_peminjaman', [RiwayatPeminjamanController::class, 'index'])->name('riwayat_peminjaman');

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

    // --- DASHBOARD ADMIN UKM & APPROVAL & PENGAMBILAN BARANG ---
    Route::get('/dashboard_admin_ukm', [DashboardAdminUkmController::class, 'index'])->name('dashboard_admin_ukm');

    // Route Aksi untuk Tombol Setujui, Tolak, Konfirmasi Biaya, Pengambilan & Pengembalian
    Route::patch('/peminjaman/{id}/setuju', [DashboardAdminUkmController::class, 'setuju'])->name('peminjaman.setuju');
    Route::patch('/peminjaman/{id}/tolak', [DashboardAdminUkmController::class, 'tolak'])->name('peminjaman.tolak');
    Route::patch('/peminjaman/{id}/konfirmasi-biaya', [DashboardAdminUkmController::class, 'konfirmasiBiaya'])->name('peminjaman.konfirmasi_biaya');
    Route::patch('/peminjaman/{id}/konfirmasi-pengambilan', [DashboardAdminUkmController::class, 'konfirmasiPengambilan'])->name('peminjaman.konfirmasi_pengambilan');
    Route::patch('/peminjaman/{id}/konfirmasi-pengembalian', [DashboardAdminUkmController::class, 'konfirmasiPengembalian'])->name('peminjaman.konfirmasi_pengembalian');
    Route::patch('/peminjaman/{id}/tolak-pengembalian', [DashboardAdminUkmController::class, 'tolakPengembalian'])->name('peminjaman.tolak_pengembalian');

    Route::get('/approval_page', function () {
        return redirect()->route('dashboard_admin_ukm');
    })->name('approval_page');

    Route::get('peminjaman_aktif', [DashboardAdminUkmController::class, 'detail'])->name('peminjaman_aktif');
    Route::get('peminjaman_aktif/{id}', [DashboardAdminUkmController::class, 'detail'])->name('peminjaman_aktif.detail');

    Route::post('/notifikasi/mark-read', function (\Illuminate\Http\Request $request) {
        $id = $request->input('id');
        if ($id) {
            \Illuminate\Support\Facades\DB::table('notifikasi')
                ->where('id', $id)
                ->where('pengguna_id', Auth::id())
                ->update(['dibaca' => true]);
        }
        $unread = \Illuminate\Support\Facades\DB::table('notifikasi')
            ->where('pengguna_id', Auth::id())
            ->where('dibaca', false)
            ->count();

        return response()->json([
            'success' => true,
            'unread_count' => $unread,
        ]);
    })->name('notifikasi.mark_read');

    // --- MANAJEMEN INVENTARIS, QR, DETAIL & EDIT BARANG ---
    Route::get('manajemen_inventaris', [AlatController::class, 'index'])->name('manajemen_inventaris');
    Route::get('/form_tambah_barang', [AlatController::class, 'create'])->name('form_tambah_barang');
    Route::post('/manajemen_inventaris/store', [AlatController::class, 'store'])->name('alat.store');

    Route::get('/inventaris/cetak-semua-qr', [AlatController::class, 'cetakSemuaQr'])->name('alat.cetak_semua_qr');
    Route::get('/inventaris/{id}/cetak-qr', [AlatController::class, 'cetakQr'])->name('alat.cetak_qr');

    Route::get('/manajemen_inventaris/{id}', [AlatController::class, 'show'])->name('alat.show');
    Route::get('/manajemen_inventaris/{id}/edit', [AlatController::class, 'edit'])->name('alat.edit');
    Route::put('/manajemen_inventaris/{id}', [AlatController::class, 'update'])->name('alat.update');
    Route::delete('/manajemen_inventaris/{id}', [AlatController::class, 'destroy'])->name('alat.destroy');

    // --- PROFIL UKM & EDIT PROFIL ---
    Route::get('profil_ukm', [ProfilUkmController::class, 'show'])->name('profil_ukm');
    Route::get('/edit_profile', [ProfilUkmController::class, 'edit'])->name('edit_profile');
    Route::get('/profil-ukm/edit', [ProfilUkmController::class, 'edit'])->name('profil_ukm.edit');
    Route::put('/profil_ukm', [ProfilUkmController::class, 'update'])->name('profil_ukm.update');

    // --- ROUTE ALIASES UNTUK KOMPATIBILITAS ADMIN UKM ---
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

    // --- LOGOUT ---
    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    })->name('logout');

});