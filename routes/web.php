<?php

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

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');

Route::get('/admin/kelola-data', function () {
    return view('admin.kelola-data');
})->name('admin.kelola-data');
