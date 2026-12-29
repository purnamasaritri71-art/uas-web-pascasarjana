<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\Seminar;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class PublicController extends Controller
{
    public function home(): View
    {
        return view('public.home', [
            'news' => News::published()->latest('published_at')->take(3)->get(),
            'announcements' => Announcement::published()->latest('published_at')->take(4)->get(),
            'studyPrograms' => StudyProgram::orderBy('name')->take(4)->get(),
            'facilities' => Facility::orderBy('name')->take(3)->get(),
            'seminars' => Seminar::orderBy('event_date')->take(4)->get(),
            'totalStudyPrograms' => StudyProgram::count(),
            's2Count' => StudyProgram::byDegree('S2')->count(),
            's3Count' => StudyProgram::byDegree('S3')->count(),
        ]);
    }

    public function beritaPengumuman(Request $request): View
    {
        $term = $request->string('q')->toString();
        $kategoriInput = $request->string('kategori', $request->string('jenis', $request->string('tipe', $request->string('filter')))->toString())->toString();
        $kategori = match (mb_strtolower(trim($kategoriInput))) {
            'berita', 'berita-kampus', 'berita kampus', 'news' => 'berita',
            'pengumuman', 'pengumuman-resmi', 'pengumuman resmi', 'announcement', 'announcements' => 'pengumuman',
            default => 'semua',
        };

        if ($kategori === 'berita') {
            $items = News::published()
                ->when($term !== '', fn ($query) => $query->search($term, ['title', 'excerpt', 'body']))
                ->latest('published_at')
                ->paginate(10)
                ->withQueryString()
                ->through(fn (News $item) => (object) [
                    'type' => 'berita',
                    'typeLabel' => 'Berita Kampus',
                    'title' => $item->title,
                    'summary' => $item->excerpt,
                    'body' => $item->body,
                    'imageUrl' => $item->thumbnail_url,
                    'published_at' => $item->published_at,
                    'route' => route('public.berita.show', $item),
                    'author' => $item->user?->name,
                ]);
        } elseif ($kategori === 'pengumuman') {
            $items = Announcement::published()
                ->when($term !== '', fn ($query) => $query->search($term, ['title', 'body']))
                ->latest('published_at')
                ->paginate(10)
                ->withQueryString()
                ->through(fn (Announcement $item) => (object) [
                    'type' => 'pengumuman',
                    'typeLabel' => 'Pengumuman Resmi',
                    'title' => $item->title,
                    'summary' => $item->body,
                    'body' => $item->body,
                    'imageUrl' => null,
                    'published_at' => $item->published_at,
                    'route' => route('public.pengumuman.show', $item),
                    'author' => $item->user?->name,
                ]);
        } else {
            $news = News::published()
                ->when($term !== '', fn ($query) => $query->search($term, ['title', 'excerpt', 'body']))
                ->get()
                ->map(fn (News $item) => (object) [
                    'type' => 'berita',
                    'typeLabel' => 'Berita Kampus',
                    'title' => $item->title,
                    'summary' => $item->excerpt,
                    'body' => $item->body,
                    'imageUrl' => $item->thumbnail_url,
                    'published_at' => $item->published_at,
                    'route' => route('public.berita.show', $item),
                    'author' => $item->user?->name,
                ]);

            $announcements = Announcement::published()
                ->when($term !== '', fn ($query) => $query->search($term, ['title', 'body']))
                ->get()
                ->map(fn (Announcement $item) => (object) [
                    'type' => 'pengumuman',
                    'typeLabel' => 'Pengumuman Resmi',
                    'title' => $item->title,
                    'summary' => $item->body,
                    'body' => $item->body,
                    'imageUrl' => null,
                    'published_at' => $item->published_at,
                    'route' => route('public.pengumuman.show', $item),
                    'author' => $item->user?->name,
                ]);

            $all = $news->concat($announcements)
                ->sortByDesc('published_at')
                ->values();

            $perPage = 10;
            $page = max(1, (int) $request->query('page', 1));
            $items = (new LengthAwarePaginator(
                $all->slice(($page - 1) * $perPage, $perPage)->values(),
                $all->count(),
                $perPage,
                $page,
                ['path' => $request->url()]
            ))->withQueryString();
        }

        return view('public.berita-pengumuman', [
            'items' => $items,
            'term' => $term,
            'kategori' => $kategori,
            'featured' => $items->first(),
        ]);
    }

    public function programStudiFasilitas(Request $request): View
    {
        $jenjang = $request->string('jenjang')->toString();

        $studyPrograms = StudyProgram::query()
            ->when(in_array($jenjang, ['S2', 'S3'], true), fn ($query) => $query->byDegree($jenjang))
            ->orderBy('name')
            ->get();

        $facilities = Facility::orderBy('name')->get();

        return view('public.program-studi-fasilitas', [
            'studyPrograms' => $studyPrograms,
            'facilities' => $facilities,
            'jenjang' => $jenjang,
        ]);
    }

    public function jadwalSeminar(Request $request): View
    {
        $term = $request->string('q')->toString();
        $jenjang = $request->string('jenjang')->toString();
        $status = $request->string('status')->toString();

        $query = Seminar::query()
            ->when($term !== '', fn ($query) => $query->search($term, ['title', 'speaker', 'location', 'summary']))
            ->when(in_array($jenjang, ['S2', 'S3', 'Umum'], true), fn ($query) => $query->byDegreeLevel($jenjang))
            ->when($status === 'mendatang', fn ($query) => $query->where('event_date', '>=', now()))
            ->when($status === 'selesai', fn ($query) => $query->where('event_date', '<', now()))
            ->orderBy('event_date');

        return view('public.jadwal-seminar', [
            'seminars' => $query->paginate(10)->withQueryString(),
            'term' => $term,
            'jenjang' => $jenjang,
            'status' => $status,
            'total' => Seminar::count(),
            'upcoming' => Seminar::where('event_date', '>=', now())->count(),
        ]);
    }

    public function detail(string $section, string $slug): View
    {
        [$model, $label] = match ($section) {
            'berita' => [News::published(), 'Berita Kampus'],
            'pengumuman' => [Announcement::published(), 'Pengumuman Resmi'],
            'program-studi' => [StudyProgram::query(), 'Program Studi'],
            'fasilitas' => [Facility::query(), 'Fasilitas Akademik'],
            'seminar' => [Seminar::query(), 'Jadwal Seminar'],
            default => abort(404),
        };

        $item = $model->where('slug', $slug)->firstOrFail();

        return view('public.detail', [
            'item' => $item,
            'section' => $section,
            'label' => $label,
        ]);
    }
}
