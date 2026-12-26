@extends('layouts.public')

@section('title', 'Program Studi & Fasilitas — Sekolah Pascasarjana Universitas Nusantara')

@section('content')
<main class="flex-1">
    <section class="bg-light-primary-container text-light-on-primary border-b border-light-outline">
      <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-gutter-xl py-gutter-xl flex flex-col gap-gutter-sm">
        <nav aria-label="Breadcrumb" class="font-body text-body-sm text-light-on-primary-container flex items-center gap-1.5">
          <a href="{{ route('home') }}" class="hover:text-gold-bright">Beranda</a>
          <span>/</span>
          <span class="text-gold-bright">Program Studi &amp; Fasilitas</span>
        </nav>
        <h1 class="font-display text-display-md-mobile lg:text-display-md text-light-on-primary">Program Studi S2, S3 &amp; Fasilitas</h1>
        <p class="font-body text-body-lg text-light-on-primary-container max-w-prose">
          Daftar lengkap program Magister dan Doktor multidisiplin beserta fasilitas laboratorium, perpustakaan, dan ruang sidang akademik.
        </p>
      </div>
    </section>

    <section class="max-w-[1280px] mx-auto px-gutter-md lg:px-gutter-xl py-section flex flex-col gap-gutter-lg">
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-gutter-md border-b border-light-outline-variant pb-gutter-md">
        <div>
          <span class="font-label text-label-md text-light-secondary uppercase">Katalog Akademik</span>
          <h2 class="font-headline text-headline-lg text-light-primary">Program Studi Pascasarjana</h2>
        </div>
        <div class="flex flex-wrap items-center gap-gutter-sm">
          <a href="{{ route('program-studi-fasilitas') }}" class="px-gutter-md py-2 rounded-full font-label text-label-md {{ $jenjang === '' ? 'bg-light-primary-container text-light-on-primary' : 'bg-light-surface-container-low text-light-on-surface hover:bg-light-surface-container' }}">Semua Jenjang</a>
          <a href="{{ route('program-studi-fasilitas', ['jenjang' => 'S2']) }}" class="px-gutter-md py-2 rounded-full font-label text-label-md {{ $jenjang === 'S2' ? 'bg-light-primary-container text-light-on-primary' : 'bg-light-surface-container-low text-light-on-surface hover:bg-light-surface-container' }}">Magister (S2)</a>
          <a href="{{ route('program-studi-fasilitas', ['jenjang' => 'S3']) }}" class="px-gutter-md py-2 rounded-full font-label text-label-md {{ $jenjang === 'S3' ? 'bg-light-primary-container text-light-on-primary' : 'bg-light-surface-container-low text-light-on-surface hover:bg-light-surface-container' }}">Doktor (S3)</a>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
        @forelse ($studyPrograms as $program)
          <article data-component-id="card-action" data-component-type="card" data-component-variant="action" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col justify-between gap-gutter-md h-full">
            <div class="flex flex-col gap-gutter-sm">
              <header class="flex flex-col gap-gutter-xs">
                <div class="flex items-center justify-between gap-2">
                  <span class="px-2.5 py-0.5 rounded-sm bg-light-primary-container text-light-on-primary-container font-label text-label-sm">{{ $program->degree === 'S3' ? 'Doktor (S3)' : 'Magister (S2)' }}</span>
                  <span class="px-2.5 py-0.5 rounded-sm bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">{{ $program->accreditation ?: 'Terakreditasi' }}</span>
                </div>
                <h3 class="font-headline text-headline-sm text-light-on-surface pt-1" data-design-text-token="headline-sm">{{ $program->name }}</h3>
              </header>
              <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">{{ \Illuminate\Support\Str::limit($program->summary, 180) }}</p>
            </div>
            <footer class="pt-gutter-sm border-t border-light-outline-variant">
              <a href="{{ route('public.program-studi.show', $program) }}" class="font-label text-label-lg text-light-primary hover:text-light-secondary inline-flex items-center gap-1">
                <span>Detail Program</span>
                <span class="material-symbols-outlined text-body-md" aria-hidden="true">chevron_right</span>
              </a>
            </footer>
          </article>
        @empty
          <p class="font-body text-body-md text-light-on-surface-variant">Belum ada program studi untuk jenjang ini.</p>
        @endforelse
      </div>
    </section>

    <section id="fasilitas" class="bg-light-surface-container-low border-t border-light-outline-variant">
      <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-gutter-xl py-section flex flex-col gap-gutter-lg">
        <div>
          <span class="font-label text-label-md text-light-secondary uppercase">Infrastruktur Akademik</span>
          <h2 class="font-headline text-headline-lg text-light-primary">Fasilitas Sekolah Pascasarjana</h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter-lg items-stretch">
          @forelse ($facilities as $facility)
            <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col h-full">
              @if ($facility->image_url)
                <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" class="h-52 w-full object-cover">
              @endif
              <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
                <h3 class="font-headline text-headline-sm text-light-on-surface">{{ $facility->name }}</h3>
                <p class="font-body text-body-md text-light-on-surface-variant">{{ \Illuminate\Support\Str::limit($facility->description, 180) }}</p>
                <a href="{{ route('public.fasilitas.show', $facility) }}" class="font-label text-label-lg text-light-primary hover:text-light-secondary inline-flex items-center gap-1 pt-1">
                  <span>Detail Fasilitas</span>
                  <span class="material-symbols-outlined text-body-md" aria-hidden="true">chevron_right</span>
                </a>
              </div>
            </article>
          @empty
            <p class="font-body text-body-md text-light-on-surface-variant">Belum ada data fasilitas.</p>
          @endforelse
        </div>
      </div>
    </section>
  </main>
@endsection
