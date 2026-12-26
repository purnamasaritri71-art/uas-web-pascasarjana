<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\KelolaDataController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\SeminarController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PublicController;
use App\Models\Announcement;
use App\Models\News;
use App\Models\Seminar;
use App\Models\StudyProgram;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/berita-pengumuman', [PublicController::class, 'beritaPengumuman'])->name('berita-pengumuman');
Route::get('/program-studi-fasilitas', [PublicController::class, 'programStudiFasilitas'])->name('program-studi-fasilitas');
Route::get('/jadwal-seminar', [PublicController::class, 'jadwalSeminar'])->name('jadwal-seminar');

Route::get('/berita/{slug}', fn (string $slug) => app(PublicController::class)->detail('berita', $slug))->name('public.berita.show');
Route::get('/pengumuman/{slug}', fn (string $slug) => app(PublicController::class)->detail('pengumuman', $slug))->name('public.pengumuman.show');
Route::get('/program-studi/{slug}', fn (string $slug) => app(PublicController::class)->detail('program-studi', $slug))->name('public.program-studi.show');
Route::get('/fasilitas/{slug}', fn (string $slug) => app(PublicController::class)->detail('fasilitas', $slug))->name('public.fasilitas.show');
Route::get('/seminar/{slug}', fn (string $slug) => app(PublicController::class)->detail('seminar', $slug))->name('public.seminar.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:login')->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard', [
            'totalPublications' => News::count() + Announcement::count(),
            'upcomingSeminars' => Seminar::where('event_date', '>=', now())->count(),
            'totalStudyPrograms' => StudyProgram::count(),
            's2Count' => StudyProgram::byDegree('S2')->count(),
            's3Count' => StudyProgram::byDegree('S3')->count(),
            'recentSeminars' => Seminar::orderBy('event_date')->take(5)->get(),
            'recentNews' => News::published()->latest('published_at')->take(3)->get(),
            'recentAnnouncements' => Announcement::published()->latest('published_at')->take(3)->get(),
        ]);
    })->name('dashboard');

    Route::get('/kelola-data', KelolaDataController::class)->name('kelola-data');

    Route::resource('news', NewsController::class)->except('show');
    Route::resource('announcements', AnnouncementController::class)->except('show');
    Route::resource('seminars', SeminarController::class)->except('show');
    Route::resource('study-programs', StudyProgramController::class)->except('show');
    Route::resource('facilities', FacilityController::class)->except('show');
    Route::resource('users', UserController::class)->except('show');
});
