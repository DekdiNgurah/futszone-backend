<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

// 1. Public Routes (Tanpa Login - Frontpage & Login)
Route::post('/login', [AuthController::class, 'login']);

// 2. Protected Routes (Wajib Login + Akun Aktif)
Route::middleware(['auth:sanctum', 'active_user'])->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Area Bersama: Super Admin & Staff
    Route::middleware('role:super_admin,staff')->group(function () {
        Route::get('/admin/operational-check', function () {
            return response()->json([
                'message' => 'Akses diizinkan untuk Super Admin dan Staff (Data Booking & Check-in).',
            ]);
        });
    });

    // Area Eksklusif: Hanya Super Admin
    Route::middleware('role:super_admin')->group(function () {
        Route::get('/admin/super-check', function () {
            return response()->json([
                'message' => 'Akses khusus Super Admin (Manajemen Staff & AI Insight).',
            ]);
        });
    });
});