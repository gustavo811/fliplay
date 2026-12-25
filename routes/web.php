<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - FlipPlay Frontend Client (Modul 6)
|--------------------------------------------------------------------------
|
| Halaman frontend yang terhubung langsung ke REST API FlipPlay via JWT.
|
*/

Route::view('/', 'home')->name('home');
Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');
Route::view('/my-collection', 'collection')->name('collection');
Route::view('/creator-studio', 'creator.studio')->name('creator.studio');
