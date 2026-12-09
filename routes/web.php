<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuruController;

// HALAMAN UTAMA
Route::get('/', function () {
    return view('index');
})->name('home');

// HALAMAN ABOUT
Route::get('/about', function () {
    return view('about');
})->name('about');

// LOGIN ADMIN
Route::get('/login-admin', function () {
    return view('login-admin');
})->name('login');

Route::post('/login-admin', [AuthController::class, 'login'])
    ->name('login.process');

// DATA GURU (BISA DIAKSES TANPA LOGIN)
Route::get('/data-guru', [GuruController::class, 'index'])
    ->name('guru.index');

// HALAMAN KHUSUS ADMIN
Route::middleware('auth')->group(function () {

    // DASHBOARD ADMIN
    Route::get('/dashboard', function () {
        return view('index');
    })->name('dashboard');

    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // TAMBAH GURU
    Route::get('/tambah-guru', [GuruController::class, 'create'])
        ->name('guru.create');

    Route::post('/simpan-guru', [GuruController::class, 'store'])
        ->name('guru.store');

    // EDIT GURU
    Route::get('/data-guru/{id}/edit', [GuruController::class, 'edit'])
        ->name('guru.edit');

    // UPDATE GURU
    Route::put('/data-guru/{id}', [GuruController::class, 'update'])
        ->name('guru.update');

    // HAPUS GURU
    Route::delete('/data-guru/{id}', [GuruController::class, 'destroy'])
        ->name('guru.destroy');

});
