@extends('layouts.admin')

@section('title', 'Dashboard Pengelola — Portal Pascasarjana')
@section('mobile-title', 'Dashboard Pengelola')

@section('content')
    <header class="bg-light-surface-container-lowest border-b border-light-outline-variant px-gutter-md lg:px-gutter-xl py-gutter-md flex flex-wrap items-center justify-between gap-gutter-md">
      <div>
        <h1 class="font-headline text-headline-lg text-light-primary">Dashboard Pengelola</h1>
        <p class="font-body text-body-sm text-light-on-surface-variant">Pemantauan konten, jadwal seminar, dan aktivitas terbaru.</p>
      </div>
      <div class="flex items-center gap-gutter-sm bg-light-surface-container-low px-3 py-2 rounded border border-light-outline-variant">
        <div class="w-8 h-8 rounded-full bg-light-primary-container text-gold-bright flex items-center justify-center font-label text-label-md">{{ mb_substr((string) auth()->user()?->name, 0, 2) }}</div>
        <div class="flex flex-col">
          <span class="font-label text-label-md text-light-on-surface">{{ auth()->user()?->name }}</span>
          <span class="font-body text-body-sm text-light-on-surface-variant">{{ ucfirst(auth()->user()?->role ?? 'editor') }}</span>
        </div>
      </div>
    </header>

    <main class="flex-1 p-gutter-md lg:p-gutter-xl flex flex-col gap-gutter-xl">
      <section aria-label="Statistik Portal" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-md">
        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-xs">
          <div class="flex items-center justify-between">
            <span class="font-label text-label-md text-light-on-surface-variant">Total Berita &amp; Pengumuman</span>
            <span class="material-symbols-outlined text-light-primary" aria-hidden="true">newspaper</span>
          </div>
          <div class="font-headline text-display-md-mobile text-light-primary tabular-nums">{{ $totalPublications }}</div>
          <span class="font-body text-body-sm text-light-on-surface-variant">Data aktif di database</span>
        </div>

        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-xs">
          <div class="flex items-center justify-between">
            <span class="font-label text-label-md text-light-on-surface-variant">Seminar Terjadwal</span>
            <span class="material-symbols-outlined text-light-secondary" aria-hidden="true">event_note</span>
          </div>
          <div class="font-headline text-display-md-mobile text-light-primary tabular-nums">{{ $upcomingSeminars }}</div>
          <span class="font-body text-body-sm text-light-on-surface-variant">Agenda mendatang</span>
        </div>

        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-xs">
          <div class="flex items-center justify-between">
            <span class="font-label text-label-md text-light-on-surface-variant">Program Studi S2 &amp; S3</span>
            <span class="material-symbols-outlined text-light-primary" aria-hidden="true">school</span>
          </div>
          <div class="font-headline text-display-md-mobile text-light-primary tabular-nums">{{ $totalStudyPrograms }}</div>
          <span class="font-body text-body-sm text-light-on-surface-variant">{{ $s2Count }} Magister • {{ $s3Count }} Doktor</span>
        </div>
      </section>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
        <section class="lg:col-span-7 flex flex-col gap-gutter-md">
          <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
            <h2 class="font-headline text-headline-md text-light-primary">Agenda Seminar Terdekat</h2>
            <a href="{{ route('admin.seminars.index') }}" class="font-label text-label-md text-light-primary hover:text-light-secondary">Kelola Jadwal</a>
          </div>
          <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-x-auto shadow-sm">
            <table class="w-full text-left border-collapse min-w-[480px]">
              <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                <tr>
                  <th scope="col" class="px-2.5 py-3 font-label text-label-md text-light-on-surface">Tanggal</th>
                  <th scope="col" class="px-2.5 py-3 font-label text-label-md text-light-on-surface">Jam</th>
                  <th scope="col" class="px-2.5 py-3 font-label text-label-md text-light-on-surface">Pembicara</th>
                  <th scope="col" class="px-2.5 py-3 font-label text-label-md text-light-on-surface">Jenjang</th>
                  <th scope="col" class="px-2.5 py-3 font-label text-label-md text-light-on-surface">Lokasi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-light-outline-variant">
                @forelse ($recentSeminars as $seminar)
                  <tr class="hover:bg-light-surface-container-low transition-colors">
                    <td class="px-2.5 py-3 font-mono text-body-sm text-light-on-surface tabular-nums whitespace-nowrap">{{ $seminar->event_date?->translatedFormat('d M Y') ?? '—' }}</td>
                    <td class="px-2.5 py-3 font-mono text-body-sm text-light-on-surface-variant tabular-nums whitespace-nowrap">{{ $seminar->event_date?->format('H:i') ?? '—' }}</td>
                    <td class="px-2.5 py-3 font-body text-body-md">{{ \Illuminate\Support\Str::limit($seminar->title, 48) }}</td>
                    <td class="px-2.5 py-3 font-body text-body-sm text-light-on-surface-variant">{{ $seminar->degree_level }}</td>
                    <td class="px-2.5 py-3 font-body text-body-sm text-light-on-surface-variant">{{ $seminar->location }}</td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="5" class="px-2.5 py-gutter-lg text-center font-body text-body-md text-light-on-surface-variant">Belum ada jadwal seminar.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </section>

        <section class="lg:col-span-5 flex flex-col gap-gutter-md">
          <h2 class="font-headline text-headline-md text-light-primary">Pintasan</h2>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-sm">
            <a href="{{ route('admin.news.index') }}" class="bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-primary rounded-md p-gutter-md flex items-center gap-gutter-sm transition-colors">
              <span class="material-symbols-outlined text-light-primary" aria-hidden="true">add_circle</span>
              <span class="font-label text-label-md text-light-on-surface">Terbitkan Berita</span>
            </a>
            <a href="{{ route('admin.announcements.index') }}" class="bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-primary rounded-md p-gutter-md flex items-center gap-gutter-sm transition-colors">
              <span class="material-symbols-outlined text-light-secondary" aria-hidden="true">campaign</span>
              <span class="font-label text-label-md text-light-on-surface">Buat Pengumuman</span>
            </a>
            <a href="{{ route('admin.seminars.index') }}" class="bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-primary rounded-md p-gutter-md flex items-center gap-gutter-sm transition-colors">
              <span class="material-symbols-outlined text-light-primary" aria-hidden="true">event</span>
              <span class="font-label text-label-md text-light-on-surface">Tambah Jadwal Seminar</span>
            </a>
            @if (auth()->user()?->isAdmin())
            <a href="{{ route('admin.users.index') }}" class="bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-primary rounded-md p-gutter-md flex items-center gap-gutter-sm transition-colors">
              <span class="material-symbols-outlined text-light-primary" aria-hidden="true">person_add</span>
              <span class="font-label text-label-md text-light-on-surface">Kelola Pengguna</span>
            </a>
            @endif
          </div>

          <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex flex-col gap-gutter-sm">
            <h3 class="font-label text-label-lg text-light-on-surface">Publikasi Terakhir</h3>
            <ul class="divide-y divide-light-outline-variant font-body text-body-sm">
              @forelse ($recentNews->concat($recentAnnouncements)->sortByDesc('published_at')->take(4) as $post)
                <li class="py-2 flex justify-between gap-2">
                  <span class="text-light-on-surface">{{ \Illuminate\Support\Str::limit($post->title, 52) }}</span>
                  <span class="font-mono text-light-on-surface-variant tabular-nums shrink-0">{{ $post->published_at?->translatedFormat('d M') ?? 'Draf' }}</span>
                </li>
              @empty
                <li class="py-2 text-light-on-surface-variant">Belum ada publikasi.</li>
              @endforelse
            </ul>
          </div>
        </section>
      </div>
    </main>
@endsection
