<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

// --- RUTE PUBLIK ---
Route::get('/', function () {
    return view('dashboard');
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard'); // Guest & Nasabah pakai ini

Route::get('/login', function () {
    return view('auth.login');
})->name('login');
Route::post('/login', [UserController::class, 'login'])->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');
Route::post('/register', [UserController::class, 'register'])->name('register');

Route::post('/logout', [UserController::class, 'logout'])->name('logout');


// --- RUTE TERPROTEKSI (Harus Login) ---
Route::middleware(['auth'])->group(function () {

    // Khusus Admin
    Route::middleware(['role:2'])->prefix('admin')->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        });
        // Tambahkan rute admin lainnya di sini (T6)
    });

    // Khusus Nasabah
    Route::middleware(['role:1'])->group(function () {
        Route::get('/nasabah/dashboard', function () {
            return view('nasabah.dashboard');
        })->name('nasabah.dashboard');

        Route::get('/profil', function () {
            return view('nasabah.profil');
        })->name('profil');
    });
});
