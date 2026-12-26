<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\Seminar;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_renders_database_content_instead_of_sample_data(): void
    {
        $editor = User::factory()->editor()->create();
        $news = News::factory()->for($editor)->create([
            'title' => 'Berita Database Pascasarjana',
            'excerpt' => 'Ringkasan dari database',
            'published_at' => now(),
        ]);
        $announcement = Announcement::factory()->for($editor)->create([
            'title' => 'Pengumuman Database Yudisium',
            'published_at' => now(),
        ]);
        $program = StudyProgram::factory()->for($editor)->create([
            'name' => 'Magisterdatabase Ilmu Data',
            'degree' => 'S2',
        ]);
        $facility = Facility::factory()->for($editor)->create([
            'name' => 'Lab Database Riset',
        ]);
        $seminar = Seminar::factory()->for($editor)->create([
            'title' => 'Seminar Database Ketahanan Pangan',
            'event_date' => now()->addDays(3),
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Berita Database Pascasarjana')
            ->assertSee('Pengumuman Database Yudisium')
            ->assertSee('Magisterdatabase Ilmu Data')
            ->assertSee('Lab Database Riset')
            ->assertSee('Seminar Database Ketahanan Pangan')
            ->assertDontSee('Wisuda Pascasarjana Periode IV')
            ->assertDontSee('Simposium Nasional Riset Berkelanjutan')
            ->assertDontSee('Data contoh — siap dihubungkan ke database');

        $this->get(route('public.berita.show', $news))->assertOk()->assertSee('Berita Database Pascasarjana');
        $this->get(route('public.pengumuman.show', $announcement))->assertOk()->assertSee('Pengumuman Database Yudisium');
        $this->get(route('public.program-studi.show', $program))->assertOk()->assertSee('Magisterdatabase Ilmu Data');
        $this->get(route('public.fasilitas.show', $facility))->assertOk()->assertSee('Lab Database Riset');
        $this->get(route('public.seminar.show', $seminar))->assertOk()->assertSee('Seminar Database Ketahanan Pangan');
    }

    public function test_news_and_announcements_public_list_supports_search_pagination_and_slug_detail(): void
    {
        $editor = User::factory()->editor()->create();
        News::factory()->count(12)->for($editor)->sequence(fn ($s) => ['title' => 'Artikel Riset '.$s->index, 'published_at' => now()])->create();
        $draft = News::factory()->for($editor)->create(['title' => 'Artikel Draf Rahasia', 'published_at' => null]);
        $announcement = Announcement::factory()->for($editor)->create(['title' => 'Pengumuman Hibah Khusus', 'published_at' => now()]);

        $this->get(route('berita-pengumuman'))
            ->assertOk()
            ->assertViewHas('items', fn ($items) => $items->count() === 10)
            ->assertSee('Artikel Riset')
            ->assertDontSee('Artikel Draf Rahasia');

        $this->get(route('berita-pengumuman', ['q' => 'HIBAH KHUSUS']))
            ->assertOk()
            ->assertSee('Pengumuman Hibah Khusus');

        $this->get(route('public.berita.show', $draft))->assertNotFound();
        $this->get(route('public.pengumuman.show', $announcement))->assertOk()->assertSee('Pengumuman Hibah Khusus');
    }

    public function test_program_study_and_seminar_filters_use_database(): void
    {
        $editor = User::factory()->editor()->create();
        StudyProgram::factory()->for($editor)->create(['name' => 'Magister Teknik S2', 'degree' => 'S2']);
        StudyProgram::factory()->s3()->for($editor)->create(['name' => 'Doktor Kebijakan S3']);
        Seminar::factory()->for($editor)->create([
            'title' => 'Seminar S2 Mendatang',
            'degree_level' => 'S2',
            'event_date' => now()->addWeek(),
        ]);
        Seminar::factory()->for($editor)->create([
            'title' => 'Seminar S3 Selesai',
            'degree_level' => 'S3',
            'event_date' => now()->subWeek(),
        ]);

        $this->get(route('program-studi-fasilitas', ['jenjang' => 'S3']))
            ->assertOk()
            ->assertSee('Doktor Kebijakan S3')
            ->assertDontSee('Magister Teknik S2');

        $this->get(route('jadwal-seminar', ['status' => 'mendatang']))
            ->assertOk()
            ->assertSee('Seminar S2 Mendatang')
            ->assertDontSee('Seminar S3 Selesai');

        $this->get(route('jadwal-seminar', ['jenjang' => 'S3', 'q' => 'SELESAI']))
            ->assertOk()
            ->assertSee('Seminar S3 Selesai')
            ->assertDontSee('Seminar S2 Mendatang');
    }
}
