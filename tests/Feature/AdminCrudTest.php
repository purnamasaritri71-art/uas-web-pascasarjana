<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\Seminar;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    private function disk(): string
    {
        return config('filesystems.default');
    }

    public function test_editor_manages_news_with_unique_slug_search_and_configured_disk(): void
    {
        Storage::fake($this->disk());
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->post(route('admin.news.store'), [
            'title' => 'Riset Energi Berkelanjutan',
            'excerpt' => 'Ringkasan riset energi',
            'body' => 'Isi lengkap artikel riset energi.',
            'published_at' => '2026-12-20T09:00',
            'thumbnail' => UploadedFile::fake()->image('sampul.jpg'),
        ])->assertRedirect(route('admin.news.index'))->assertSessionHas('status');

        $news = News::firstOrFail();
        $this->assertSame('riset-energi-berkelanjutan', $news->slug);
        $this->assertSame($editor->id, $news->user_id);
        $this->assertNotNull($news->thumbnail);
        Storage::disk($this->disk())->assertExists($news->thumbnail);

        $this->actingAs($editor)->post(route('admin.news.store'), [
            'title' => 'Riset Energi Berkelanjutan',
            'excerpt' => 'Ringkasan kedua',
            'body' => 'Isi kedua',
        ])->assertRedirect(route('admin.news.index'));

        $this->assertSame('riset-energi-berkelanjutan-2', News::latest('id')->first()->slug);

        $this->actingAs($editor)->get(route('admin.news.index', ['q' => 'BERKELANJUTAN']))
            ->assertOk()
            ->assertViewHas('items', fn ($items) => $items->count() === 2)
            ->assertSee('Riset Energi Berkelanjutan');

        $oldPath = $news->thumbnail;
        $this->actingAs($editor)->put(route('admin.news.update', $news), [
            'title' => 'Riset Energi Terbarukan',
            'excerpt' => 'Ringkasan diperbarui',
            'body' => 'Isi diperbarui',
            'thumbnail' => UploadedFile::fake()->image('baru.png'),
        ])->assertRedirect(route('admin.news.index'));

        Storage::disk($this->disk())->assertMissing($oldPath);
        $this->assertNotSame($oldPath, $news->fresh()->thumbnail);
        Storage::disk($this->disk())->assertExists($news->fresh()->thumbnail);

        $currentPath = $news->fresh()->thumbnail;
        $this->actingAs($editor)->delete(route('admin.news.destroy', $news->fresh()))
            ->assertRedirect(route('admin.news.index'));

        Storage::disk($this->disk())->assertMissing($currentPath);
        $this->assertDatabaseMissing('news', ['id' => $news->id]);
    }

    public function test_editor_manages_announcements_and_seminars(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->post(route('admin.announcements.store'), [
            'title' => 'Jadwal Yudisium Februari',
            'body' => 'Pendaftaran dibuka mulai 1 Februari.',
            'published_at' => '2026-12-21T08:00',
        ])->assertRedirect(route('admin.announcements.index'));

        $announcement = Announcement::firstOrFail();
        $this->assertSame('jadwal-yudisium-februari', $announcement->slug);

        $this->actingAs($editor)->put(route('admin.announcements.update', $announcement), [
            'title' => 'Jadwal Yudisium Maret',
            'body' => 'Pendaftaran dibuka mulai 1 Maret.',
        ])->assertRedirect(route('admin.announcements.index'));

        $this->assertSame('Jadwal Yudisium Maret', $announcement->fresh()->title);
        $this->actingAs($editor)->delete(route('admin.announcements.destroy', $announcement->fresh()))
            ->assertRedirect(route('admin.announcements.index'));
        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);

        $this->actingAs($editor)->post(route('admin.seminars.store'), [
            'title' => 'Kuliah Umum Tata Kelola Air',
            'speaker' => 'Prof. Dr. Budi Santoso',
            'degree_level' => 'Umum',
            'event_date' => '2027-01-10T09:30',
            'location' => 'Auditorium Lt. 3',
            'summary' => 'Ringkasan kuliah umum.',
        ])->assertRedirect(route('admin.seminars.index'));

        $seminar = Seminar::firstOrFail();
        $this->assertSame('kuliah-umum-tata-kelola-air', $seminar->slug);

        $this->actingAs($editor)->put(route('admin.seminars.update', $seminar), [
            'title' => 'Kuliah Umum Tata Kelola Air Bersih',
            'speaker' => 'Prof. Dr. Budi Santoso',
            'degree_level' => 'Umum',
            'event_date' => '2027-01-11T09:30',
            'location' => 'Auditorium Lt. 3',
        ])->assertRedirect(route('admin.seminars.index'));

        $this->assertSame('Kuliah Umum Tata Kelola Air Bersih', $seminar->fresh()->title);
        $this->actingAs($editor)->delete(route('admin.seminars.destroy', $seminar->fresh()))
            ->assertRedirect(route('admin.seminars.index'));
        $this->assertDatabaseMissing('seminars', ['id' => $seminar->id]);
    }

    public function test_editor_cannot_manage_admin_only_resources(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get(route('admin.study-programs.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.facilities.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($editor)->post(route('admin.study-programs.store'), [])->assertForbidden();
        $this->actingAs($editor)->post(route('admin.facilities.store'), [])->assertForbidden();
        $this->actingAs($editor)->post(route('admin.users.store'), [])->assertForbidden();
    }

    public function test_admin_manages_study_programs_facilities_and_users(): void
    {
        Storage::fake($this->disk());
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.study-programs.store'), [
            'name' => 'Magister Ilmu Komputer',
            'degree' => 'S2',
            'accreditation' => 'Unggul',
            'summary' => 'Kurikulum berbasis riset komputasi.',
            'requirements' => 'Sarjana (S1) atau setara.',
            'image' => UploadedFile::fake()->image('prodi.jpg'),
        ])->assertRedirect(route('admin.study-programs.index'));

        $program = StudyProgram::firstOrFail();
        $this->assertSame('magister-ilmu-komputer', $program->slug);
        Storage::disk($this->disk())->assertExists($program->image);

        $this->actingAs($admin)->post(route('admin.facilities.store'), [
            'name' => 'Laboratorium Data Besar',
            'description' => 'Mendukung riset analitik data.',
        ])->assertRedirect(route('admin.facilities.index'));

        $facility = Facility::firstOrFail();
        $this->assertSame('laboratorium-data-besar', $facility->slug);

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Editor Baru',
            'email' => 'editor.baru@pascasarjana.ac.id',
            'role' => 'editor',
            'password' => 'PasswordAman123',
            'password_confirmation' => 'PasswordAman123',
        ])->assertRedirect(route('admin.users.index'));

        $user = User::where('email', 'editor.baru@pascasarjana.ac.id')->firstOrFail();
        $this->assertTrue(Hash::check('PasswordAman123', $user->password));
        $originalHash = $user->password;

        $this->actingAs($admin)->put(route('admin.users.update', $user), [
            'name' => 'Editor Utama',
            'email' => $user->email,
            'role' => 'editor',
        ])->assertRedirect(route('admin.users.index'));

        $this->assertSame($originalHash, $user->fresh()->password);
        $this->assertSame('Editor Utama', $user->fresh()->name);

        $programPath = $program->image;
        $this->actingAs($admin)->delete(route('admin.study-programs.destroy', $program))
            ->assertRedirect(route('admin.study-programs.index'));
        Storage::disk($this->disk())->assertMissing($programPath);

        $this->actingAs($admin)->delete(route('admin.facilities.destroy', $facility))
            ->assertRedirect(route('admin.facilities.index'));
        $this->actingAs($admin)->delete(route('admin.users.destroy', $user))
            ->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_admin_can_open_news_edit_page_from_index_link_by_id_and_slug(): void
    {
        $admin = User::factory()->admin()->create();
        $news = News::factory()->for($admin)->create(['title' => 'Berita Uji Edit']);

        $index = $this->actingAs($admin)->get(route('admin.news.index'))->assertOk();
        $index->assertSee(route('admin.news.edit', $news));

        $this->actingAs($admin)->get('/admin/news/'.$news->id.'/edit')
            ->assertOk()
            ->assertViewHas('item', fn ($item) => $item?->id === $news->id);

        $this->actingAs($admin)->get(route('admin.news.edit', $news))
            ->assertOk()
            ->assertViewHas('item', fn ($item) => $item?->id === $news->id);

        $this->actingAs($admin)->put('/admin/news/'.$news->id, [
            'title' => 'Berita Uji Edit Diubah',
            'excerpt' => 'Ringkasan diubah',
            'body' => 'Isi diubah',
        ])->assertRedirect(route('admin.news.index'));

        $this->assertSame('Berita Uji Edit Diubah', $news->fresh()->title);

        $this->actingAs($admin)->delete('/admin/news/'.$news->id)
            ->assertRedirect(route('admin.news.index'));

        $this->assertDatabaseMissing('news', ['id' => $news->id]);
    }

    public function test_admin_index_is_paginated_and_searchable(): void
    {
        $admin = User::factory()->admin()->create();
        News::factory()->count(12)->for($admin)
            ->sequence(fn ($sequence) => ['title' => 'Berita Seri '.$sequence->index])
            ->create(['published_at' => now()]);

        $this->actingAs($admin)->get(route('admin.news.index'))
            ->assertOk()
            ->assertViewHas('items', fn ($items) => $items->count() === 10 && $items->total() === 12);

        $this->actingAs($admin)->get(route('admin.news.index', ['page' => 2]))
            ->assertOk()
            ->assertViewHas('items', fn ($items) => $items->count() === 2);

        $this->actingAs($admin)->get(route('admin.news.index', ['q' => 'Seri 11']))
            ->assertOk()
            ->assertViewHas('items', fn ($items) => $items->count() === 1)
            ->assertSee('Berita Seri 11');
    }
}
