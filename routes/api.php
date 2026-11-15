<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Endpoint Publik untuk Login
Route::post('/login', [AuthController::class, 'login']);

// Endpoint Terproteksi Token Sanctum
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // Contoh endpoint ambil data profil
    Route::get('/me', function (Request $request) {
        return $request->user();
    });
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/prodi', [\App\Http\Controllers\Api\RegisterController::class, 'getProdi']);
Route::post('/register', [\App\Http\Controllers\Api\RegisterController::class, 'register']);

Route::post('/register/resend', [\App\Http\Controllers\Api\RegisterController::class, 'resend'])->middleware('throttle:5,1');
Route::post('/register/verify', [\App\Http\Controllers\Api\RegisterController::class, 'verify'])->middleware('throttle:10,1');
