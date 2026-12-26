<?php

use App\Http\Controllers\Admin\KelolaDataController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('public.home');
})->name('home');

Route::get('/berita-pengumuman', function () {
    return view('public.berita-pengumuman');
})->name('berita-pengumuman');

Route::get('/program-studi-fasilitas', function () {
    return view('public.program-studi-fasilitas');
})->name('program-studi-fasilitas');

Route::get('/jadwal-seminar', function () {
    return view('public.jadwal-seminar');
})->name('jadwal-seminar');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:login')->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::get('/kelola-data', KelolaDataController::class)->name('kelola-data');

    Route::get('/users', [UserController::class, 'index'])->middleware('role:admin')->name('users.index');
});
