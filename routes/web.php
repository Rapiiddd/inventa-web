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
    Route::get('/dashboard_admin_apk', function () {
        return view('admin_apk/dashboard_admin_apk');
    })->name('dashboard_admin_apk');

    Route::get('/dashboard_admin_ukm', function () {
        return view('admin_ukm/dashboard_admin_ukm');
    })->name('dashboard_admin_ukm');

    Route::get('/approval_page', function () {
        return redirect()->route('dashboard_admin_ukm');
    })->name('approval_page');

    // Admin Aplikasi
    Route::get('manajemen_admin', function () {
        return view('admin_apk/manajemen_admin');
    })->name('manajemen_admin');

    Route::get('master_data', function () {
        return view('admin_apk/master_data');
    })->name('master_data');

    Route::get('log_sistem', function () {
        return view('admin_apk/log_sistem');
    })->name('log_sistem');

    // Admin UKM
    Route::get('peminjaman_aktif', function () {
        return view('admin_ukm/peminjaman_aktif');
    })->name('peminjaman_aktif');

    Route::get('manajemen_inventaris', function () {
        return view('admin_ukm/manajemen_inventaris');
    })->name('manajemen_inventaris');

    Route::get('profil_ukm', function () {
        return view('admin_ukm/profil_ukm');
    })->name('profil_ukm');
});


//  Logout 
Route::post('/logout', function () {
    Auth::logout();

    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/');
})->name('logout');