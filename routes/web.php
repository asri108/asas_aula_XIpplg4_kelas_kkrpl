
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Route khusus tamu (belum login)
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('proses_login');

});

// Route yang diproteksi middleware auth
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('portofolio.dashboard');
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});
