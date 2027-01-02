<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CheckInController;
use App\Http\Controllers\CreatorStudioController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

//AUTENTIKASI

/*
|--------------------------------------------------------------------------
| API Routes - FlipPlay Media Streaming Platform (Modul 4 + Modul 5)
|--------------------------------------------------------------------------
|
| Pembagian Route:
| 1. Public Routes    : Dapat diakses tanpa token JWT.
| 2. Protected Routes : Wajib menyertakan Bearer Token JWT valid (middleware auth:api).
| 3. Role-Restricted  : Wajib login JWT DAN memiliki role sesuai (middleware role:creator).
|
*/

// ============================================================================
// 1. PUBLIC ROUTES (Tanpa Autentikasi JWT)
// ============================================================================
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'service' => 'FlipPlay REST API',
        'environment' => app()->environment(),
        'timestamp' => now()->toIso8601String(),
    ]);
});

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Katalog publik FlipPlay (melihat daftar & detail media)
Route::get('/media', [MediaController::class, 'index']);
Route::get('/media/{media}', [MediaController::class, 'show']);

// ============================================================================
// 2. PROTECTED ROUTES (Wajib JWT Bearer Token via middleware 'auth:api')
// ============================================================================
Route::middleware('auth:api')->group(function () {
    // Autentikasi pengguna terotentikasi
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/refresh', [AuthController::class, 'refresh']);

    // Koleksi pribadi & Check-in harian pengguna yang sedang login (role 'user' dan 'creator')
    Route::middleware('role:user,creator')->group(function () {
        // [PENANDA D2 - ROUTE API CHECK-IN (PROTECTED AUTH:API + ROLE)]
        // GET  /api/check-in -> Melihat status hari ini & streak milik user login
        // POST /api/check-in -> Melakukan check-in hari ini (WIB)
        Route::get('/check-in', [CheckInController::class, 'status']);
        Route::post('/check-in', [CheckInController::class, 'store']);

        Route::get('/my-collection', [UserController::class, 'myCollection']);
        Route::post('/my-collection', [UserController::class, 'addToMyCollection']);
        Route::delete('/my-collection/{media}', [UserController::class, 'removeFromMyCollection']);

        // Endpoint koleksi pengguna Modul 4 (terproteksi JWT & kepemilikan akun)
        Route::get('/users/{user}/media', [UserController::class, 'getCollection']);
        Route::post('/users/{user}/media', [UserController::class, 'addMedia']);
        Route::delete('/users/{user}/media/{media}', [UserController::class, 'removeMedia']);
    });

    // Endpoint daftar & profil user
    Route::apiResource('users', UserController::class)->only(['index', 'show']);

    // ========================================================================
    // 3. ROLE-BASED ROUTES: KHUSUS ROLE 'creator' (middleware 'role:creator')
    // ========================================================================
    Route::middleware('role:creator')->group(function () {
        // CRUD Media global & file upload thumbnail (lanjutan Modul 4)
        Route::post('/media', [MediaController::class, 'store']);
        Route::put('/media/{media}', [MediaController::class, 'update']);
        Route::patch('/media/{media}', [MediaController::class, 'update']);
        Route::delete('/media/{media}', [MediaController::class, 'destroy']);
        Route::post('/media/{media}/thumbnail', [MediaController::class, 'uploadThumbnail']);

        // Creator Studio: Manajemen CRUD konten milik creator + upload aset thumbnail
        Route::prefix('creator')->group(function () {
            Route::apiResource('media', CreatorStudioController::class)->parameters([
                'media' => 'media',
            ])->names('creator.media');
            Route::post('/media/{media}/thumbnail', [CreatorStudioController::class, 'uploadThumbnail'])
                ->name('creator.media.thumbnail');
        });
    });
});
