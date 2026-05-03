<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\TipeKamarController;
use App\Http\Controllers\Api\KamarController;
use App\Http\Controllers\Api\PemesananController;
use App\Http\Controllers\Api\ForgotPasswordController;
use Illuminate\Support\Facades\Route;

// ==================== PUBLIC ROUTES (Tanpa Login) ====================
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password/send-code', [ForgotPasswordController::class, 'sendResetCode']);
Route::post('/forgot-password/reset', [ForgotPasswordController::class, 'resetPassword']);

// Public routes untuk melihat kamar (tanpa login)
Route::get('/tipe-kamar', [TipeKamarController::class, 'index']);
Route::get('/tipe-kamar/{id}', [TipeKamarController::class, 'show']);
Route::get('/kamar', [KamarController::class, 'index']);
Route::get('/kamar/tersedia/{id_tipe_kamar}', [KamarController::class, 'tersediaByTipe']);
Route::get('/kamar/{id}', [KamarController::class, 'show']);
Route::get('/pemesanan/cek', [PemesananController::class, 'cekPesanan']);

// ==================== PROTECTED ROUTES (Harus Login) ====================
Route::middleware('auth:sanctum')->group(function () {
    
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    
    // User Management
    Route::get('/user', [UserController::class, 'index']);
    Route::get('/user/{id}', [UserController::class, 'show']);
    Route::put('/user/{id}', [UserController::class, 'update']);
    Route::delete('/user/{id}', [UserController::class, 'destroy']);
    Route::post('/user/change-password', [UserController::class, 'changePassword']);
    Route::post('/user/upload-photo', [UserController::class, 'uploadPhoto']);
    Route::post('/user/upload-photo-resepsionis', [UserController::class, 'uploadPhotoResepsionis']);
    
    // Tipe Kamar (Admin only)
    Route::post('/tipe-kamar', [TipeKamarController::class, 'store']);
    Route::put('/tipe-kamar/{id}', [TipeKamarController::class, 'update']);
    Route::delete('/tipe-kamar/{id}', [TipeKamarController::class, 'destroy']);
    Route::post('/tipe-kamar/upload-foto', [TipeKamarController::class, 'uploadFoto']);
    
    // Kamar (Admin only)
    Route::post('/kamar', [KamarController::class, 'store']);
    Route::put('/kamar/{id}', [KamarController::class, 'update']);
    Route::delete('/kamar/{id}', [KamarController::class, 'destroy']);
    Route::put('/kamar/{id}/bersihkan', [KamarController::class, 'bersihkanKamar']);
    
    // Pemesanan
    Route::get('/pemesanan', [PemesananController::class, 'index']);
    Route::post('/pemesanan', [PemesananController::class, 'store']);
    Route::get('/pemesanan/{id}', [PemesananController::class, 'show']);
    Route::put('/pemesanan/{id}', [PemesananController::class, 'update']);
    Route::delete('/pemesanan/{id}', [PemesananController::class, 'destroy']);
    Route::get('/pemesanan/tamu/{id}', [PemesananController::class, 'getByTamu']);
    Route::put('/pemesanan/{id}/batal', [PemesananController::class, 'batalPemesanan']);
    Route::put('/pemesanan/{id}/bayar-denda', [PemesananController::class, 'bayarDenda']);
    
});