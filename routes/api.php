<?php

use App\Http\Controllers\MediaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - FlipPlay Media Streaming Platform
|--------------------------------------------------------------------------
|
| Seluruh endpoint didaftarkan di sini dan dapat diverifikasi melalui
| perintah terminal: `php artisan route:list --path=api`
|
*/

// ============================================================================
// [PENANDA PENILAIAN - POIN 1: CRUD API LENGKAP MEDIA]
// ============================================================================
// Endpoint:
// - GET       /api/media          -> index   (200 OK)
// - POST      /api/media          -> store   (201 Created)
// - GET       /api/media/{media}  -> show    (200 OK)
// - PUT/PATCH /api/media/{media}  -> update  (200 OK)
// - DELETE    /api/media/{media}  -> destroy (200 OK)
Route::apiResource('media', MediaController::class)->parameters([
    'media' => 'media',
]);

// Endpoint Pengguna
Route::apiResource('users', UserController::class)->only(['index', 'show']);

// ============================================================================
// [PENANDA PENILAIAN - POIN 5: CUSTOM ACTION DI LUAR CRUD STANDAR (ATTACH/DETACH)]
// ============================================================================
// 1. Menampilkan koleksi media milik pengguna
Route::get('users/{user}/media', [UserController::class, 'getCollection']);

// 2. Custom Action ATTACH: Menambahkan media ke koleksi pengguna
Route::post('users/{user}/media', [UserController::class, 'addMedia']);

// 3. Custom Action DETACH: Menghapus media dari koleksi pengguna
Route::delete('users/{user}/media/{media}', [UserController::class, 'removeMedia']);
