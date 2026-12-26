<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\Seminar;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;

class KelolaDataController extends Controller
{
    public function __invoke(): View
    {
        $modul = request()->query('modul', 'berita');

        $policyMap = [
            'berita' => News::class,
            'pengumuman' => Announcement::class,
            'seminar' => Seminar::class,
            'prodi' => StudyProgram::class,
            'fasilitas' => Facility::class,
            'pengguna' => User::class,
        ];

        Gate::authorize('viewAny', $policyMap[$modul] ?? News::class);

        return view('admin.kelola-data');
    }
}
