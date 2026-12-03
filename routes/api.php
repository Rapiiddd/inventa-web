<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MediaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Endpoint Publik Media Storage (mendukung CORS Flutter Web & Mobile)
Route::get('/media/{path}', [MediaController::class, 'show'])->where('path', '.*');

// Endpoint Publik untuk Login
Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);

// Endpoint Terproteksi Token Sanctum
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // Ambil data profil pengguna yang sedang login
    Route::get('/me', [AuthController::class, 'me']);

    // Update foto KTM mahasiswa
    Route::post('/update-foto-ktm', [AuthController::class, 'updateFotoKtm']);

    // Update & hapus foto profil mahasiswa
    Route::post('/update-foto-profil', [AuthController::class, 'updateFotoProfil']);
    Route::delete('/foto-profil', [AuthController::class, 'deleteFotoProfil']);

    // Update kata sandi & profil mahasiswa
    Route::post('/update-password', [AuthController::class, 'updatePassword']);
    Route::post('/update-profil', [AuthController::class, 'updateProfil']);
});

Route::get('/user', [AuthController::class, 'me'])->middleware('auth:sanctum');

Route::get('/prodi', [\App\Http\Controllers\Api\RegisterController::class, 'getProdi']);
Route::post('/register', [\App\Http\Controllers\Api\RegisterController::class, 'register']);

Route::post('/register/resend', [\App\Http\Controllers\Api\RegisterController::class, 'resend'])->middleware('throttle:5,1');
Route::post('/register/verify', [\App\Http\Controllers\Api\RegisterController::class, 'verify'])->middleware('throttle:10,1');

Route::middleware('auth:sanctum')->group(function () { Route::get('/kategori', [\App\Http\Controllers\Api\KatalogController::class, 'kategori']); Route::get('/alat', [\App\Http\Controllers\Api\KatalogController::class, 'alat']); Route::get('/alat/{id}', [\App\Http\Controllers\Api\KatalogController::class, 'detail']); });

Route::middleware('auth:sanctum')->group(function () { Route::post('/peminjaman', [\App\Http\Controllers\Api\PeminjamanController::class, 'store']); Route::get('/peminjaman', [\App\Http\Controllers\Api\PeminjamanController::class, 'index']); });

Route::middleware('auth:sanctum')->post('/peminjaman/{id}/kembali', [\App\Http\Controllers\Api\PeminjamanController::class, 'kembali']);
Route::middleware('auth:sanctum')->post('/peminjaman/{id}/pengembalian', [\App\Http\Controllers\Api\PeminjamanController::class, 'kembali']);
Route::middleware('auth:sanctum')->post('/peminjaman/{id}/batal', [\App\Http\Controllers\Api\PeminjamanController::class, 'batal']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/notifikasi', [\App\Http\Controllers\Api\NotifikasiController::class, 'index']);
    Route::post('/notifikasi/read-all', [\App\Http\Controllers\Api\NotifikasiController::class, 'markAllRead']);
    Route::post('/notifikasi/{id}/read', [\App\Http\Controllers\Api\NotifikasiController::class, 'markRead']);
});
