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
| perintah `php artisan route:list`.
|
*/

// 1. CRUD Standar Media (GET /media, POST /media, GET /media/{media}, PUT/PATCH /media/{media}, DELETE /media/{media})
Route::apiResource('media', MediaController::class)->parameters([
    'media' => 'media',
]);

// 2. Endpoint Data Pengguna (GET /users, GET /users/{user})
Route::apiResource('users', UserController::class)->only(['index', 'show']);

// 3. Custom Actions Relasi Antartabel (Koleksi Media Pengguna):
// - GET /api/users/{user}/media          : Menampilkan koleksi media milik pengguna
// - POST /api/users/{user}/media         : Menambahkan media ke koleksi pengguna
// - DELETE /api/users/{user}/media/{media}: Menghapus media dari koleksi pengguna
Route::get('users/{user}/media', [UserController::class, 'getCollection']);
Route::post('users/{user}/media', [UserController::class, 'addMedia']);
Route::delete('users/{user}/media/{media}', [UserController::class, 'removeMedia']);
