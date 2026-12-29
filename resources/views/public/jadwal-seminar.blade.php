@extends('layouts.public')

@section('title', 'Jadwal & Detail Seminar — Sekolah Pascasarjana Universitas Nusantara')

@section('content')
<main class="flex-1">
    <section class="bg-light-primary-container text-light-on-primary border-b border-light-outline">
      <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-gutter-xl py-gutter-xl flex flex-col gap-gutter-sm">
        <nav aria-label="Breadcrumb" class="font-body text-body-sm text-light-on-primary-container flex items-center gap-1.5">
          <a href="{{ route('home') }}" class="hover:text-gold-bright">Beranda</a>
          <span>/</span>
          <span class="text-gold-bright">Jadwal &amp; Detail Seminar</span>
        </nav>
        <div class="flex flex-wrap items-center justify-between gap-gutter-md">
          <div>
            <h1 class="font-display text-display-md-mobile lg:text-display-md text-light-on-primary">Modul Jadwal Seminar &amp; Ujian</h1>
            <p class="font-body text-body-lg text-light-on-primary-container max-w-prose">
              Jadwal resmi seminar proposal, seminar hasil penelitian, dan ujian terbuka promosi doktor Sekolah Pascasarjana.
            </p>
          </div>
          <div class="bg-light-primary border border-gold rounded-md px-gutter-md py-3 flex items-center gap-gutter-md">
            <div>
              <div class="font-headline text-headline-md text-gold-bright tabular-nums">{{ $upcoming }}</div>
              <div class="font-body text-body-sm text-light-on-primary-container">Agenda Mendatang</div>
            </div>
            <div class="w-px h-8 bg-light-outline"></div>
            <div>
              <div class="font-headline text-headline-md text-gold-bright tabular-nums">{{ $total }}</div>
              <div class="font-body text-body-sm text-light-on-primary-container">Total Jadwal</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="bg-light-surface-container-lowest border-b border-light-outline-variant">
      <form method="GET" action="{{ route('jadwal-seminar') }}" class="max-w-[1280px] mx-auto px-gutter-md lg:px-gutter-xl py-gutter-md grid grid-cols-1 md:grid-cols-12 gap-gutter-md items-end">
        <div class="md:col-span-5">
          <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-light-on-surface">Cari Judul / Pembicara / Lokasi</span>
            <div class="relative flex items-center">
              <span class="material-symbols-outlined absolute left-3 text-light-on-surface-variant text-headline-sm pointer-events-none" aria-hidden="true">search</span>
              <input type="search" name="q" value="{{ $term }}" placeholder="Kata kunci seminar..." class="w-full pl-10 pr-gutter-md py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary">
            </div>
          </label>
        </div>
        <div class="md:col-span-3">
          <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-light-on-surface">Status</span>
            <select name="status" class="w-full px-gutter-md py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary">
              <option value="">Semua Status</option>
              <option value="mendatang" @selected($status === 'mendatang')>Mendatang</option>
              <option value="selesai" @selected($status === 'selesai')>Selesai</option>
            </select>
          </label>
        </div>
        <div class="md:col-span-2">
          <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-light-on-surface">Jenjang</span>
            <select name="jenjang" class="w-full px-gutter-md py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary">
              <option value="">Semua Jenjang</option>
              <option value="S2" @selected($jenjang === 'S2')>S2 Magister</option>
              <option value="S3" @selected($jenjang === 'S3')>S3 Doktor</option>
              <option value="Umum" @selected($jenjang === 'Umum')>Umum</option>
            </select>
          </label>
        </div>
        <div class="md:col-span-2 flex gap-gutter-sm">
          <button type="submit" class="flex-1 px-gutter-md py-2 rounded bg-light-primary-container text-light-on-primary font-label text-label-md cursor-pointer">Terapkan</button>
          <a href="{{ route('jadwal-seminar') }}" class="px-gutter-md py-2 rounded border border-light-outline-variant text-light-primary font-label text-label-md">Reset</a>
        </div>
      </form>
    </section>

    <section class="max-w-[1280px] mx-auto px-gutter-md lg:px-gutter-xl py-section flex flex-col gap-gutter-md">
      <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
        <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums">Menampilkan {{ $seminars->count() }} dari {{ $seminars->total() }} jadwal</span>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
        @forelse ($seminars as $seminar)
          <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg shadow-sm hover:border-light-primary transition-colors duration-state-change flex flex-col gap-gutter-sm">
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
              <div class="flex items-center gap-gutter-xs">
                <span class="px-2.5 py-0.5 rounded-sm bg-light-primary-container text-light-on-primary-container font-label text-label-sm">{{ $seminar->degree_level }}</span>
                <span class="px-2.5 py-0.5 rounded-sm {{ $seminar->event_date >= now() ? 'bg-success-container text-on-success-container' : 'bg-light-surface-container text-light-on-surface-variant' }} font-label text-label-sm">{{ $seminar->event_date >= now() ? 'Terjadwal' : 'Selesai' }}</span>
              </div>
              <span class="font-mono text-mono-md text-light-primary tabular-nums">{{ $seminar->event_date?->translatedFormat('d M Y • H:i') ?? '—' }}</span>
            </div>
            <h2 class="font-headline text-headline-sm text-light-on-surface">
              <a href="{{ route('public.seminar.show', $seminar) }}" class="hover:text-light-secondary hover:underline">{{ $seminar->title }}</a>
            </h2>
            <div class="flex flex-wrap items-center gap-gutter-md font-body text-body-sm text-light-on-surface-variant">
              <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-body-md" aria-hidden="true">person</span> {{ $seminar->speaker }}</span>
              <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-body-md" aria-hidden="true">location_on</span> {{ $seminar->location }}</span>
            </div>
            @if ($seminar->poster_url)
              <img src="{{ $seminar->poster_url }}" alt="Poster {{ $seminar->title }}" class="h-40 w-full rounded object-cover border border-light-outline-variant">
            @endif
            <div class="pt-1">
              <a href="{{ route('public.seminar.show', $seminar) }}" class="inline-flex items-center gap-1 font-label text-label-lg text-light-primary hover:text-light-secondary">
                <span>Lihat Detail</span>
                <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_forward</span>
              </a>
            </div>
          </article>
        @empty
          <div class="md:col-span-2 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-xl text-center font-body text-body-md text-light-on-surface-variant">
            Tidak ada jadwal seminar yang sesuai.
          </div>
        @endforelse
      </div>

      {{ $seminars->links() }}
    </section>
  </main>
@endsection
