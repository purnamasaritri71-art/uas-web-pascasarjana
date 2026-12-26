@extends('layouts.public')

@section('title', 'Berita & Pengumuman — Sekolah Pascasarjana Universitas Nusantara')

@section('content')
<main class="flex-1" x-data="{ filter: 'semua' }">
    <section class="bg-light-primary-container text-light-on-primary border-b border-light-outline">
      <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-gutter-xl py-gutter-xl flex flex-col gap-gutter-sm">
        <nav aria-label="Breadcrumb" class="font-body text-body-sm text-light-on-primary-container flex items-center gap-1.5">
          <a href="{{ route('home') }}" class="hover:text-gold-bright">Beranda</a>
          <span>/</span>
          <span class="text-gold-bright">Berita &amp; Pengumuman</span>
        </nav>
        <h1 class="font-display text-display-md-mobile lg:text-display-md text-light-on-primary">Berita &amp; Pengumuman Resmi</h1>
        <p class="font-body text-body-lg text-light-on-primary-container max-w-prose">
          Informasi kegiatan akademik, publikasi riset, jadwal pendaftaran yudisium, dan surat edaran resmi Sekolah Pascasarjana.
        </p>
      </div>
    </section>

    <section class="bg-light-surface-container-lowest border-b border-light-outline-variant">
      <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-gutter-xl py-gutter-md flex flex-col md:flex-row md:items-center justify-between gap-gutter-md">
        <div class="flex flex-wrap items-center gap-gutter-sm" role="tablist" aria-label="Kategori Publikasi">
          <button type="button" @click="filter = 'semua'" :class="filter === 'semua' ? 'bg-light-primary-container text-light-on-primary' : 'bg-light-surface-container-low text-light-on-surface hover:bg-light-surface-container'" class="px-gutter-md py-2 rounded-full font-label text-label-md cursor-pointer">Semua</button>
          <button type="button" @click="filter = 'berita'" :class="filter === 'berita' ? 'bg-light-primary-container text-light-on-primary' : 'bg-light-surface-container-low text-light-on-surface hover:bg-light-surface-container'" class="px-gutter-md py-2 rounded-full font-label text-label-md cursor-pointer">Berita Kampus</button>
          <button type="button" @click="filter = 'pengumuman'" :class="filter === 'pengumuman' ? 'bg-light-primary-container text-light-on-primary' : 'bg-light-surface-container-low text-light-on-surface hover:bg-light-surface-container'" class="px-gutter-md py-2 rounded-full font-label text-label-md cursor-pointer">Pengumuman Resmi</button>
        </div>
        <form method="GET" action="{{ route('berita-pengumuman') }}" class="w-full md:w-80" role="search">
          <label class="flex flex-col gap-gutter-xs">
            <span class="sr-only font-label text-label-md">Cari berita atau pengumuman</span>
            <div class="relative flex items-center">
              <span class="material-symbols-outlined absolute left-3 text-light-on-surface-variant text-headline-sm pointer-events-none" aria-hidden="true">search</span>
              <input type="search" name="q" value="{{ $term }}" placeholder="Cari judul berita atau pengumuman..." class="w-full pl-10 pr-gutter-md py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
            </div>
          </label>
        </form>
      </div>
    </section>

    <section class="max-w-[1280px] mx-auto px-gutter-md lg:px-gutter-xl py-section grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
      <div class="lg:col-span-6 flex flex-col gap-gutter-md">
        @forelse ($items as $entry)
          <article x-show="filter === 'semua' || filter === '{{ $entry->type }}'" data-category="{{ $entry->type }}" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg shadow-sm hover:border-light-primary transition-colors duration-state-change">
            <div class="flex items-center justify-between gap-gutter-sm mb-gutter-xs">
              <span class="px-2.5 py-0.5 rounded-sm {{ $entry->type === 'berita' ? 'bg-light-primary-container text-light-on-primary-container' : 'bg-light-secondary-container text-light-on-secondary-container' }} font-label text-label-sm">{{ $entry->typeLabel }}</span>
              <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">{{ $entry->published_at?->translatedFormat('d M Y') ?? '—' }}</span>
            </div>
            <h2 class="font-headline text-headline-sm text-light-on-surface mb-1">
              <a href="{{ $entry->route }}" class="hover:text-light-secondary hover:underline">{{ $entry->title }}</a>
            </h2>
            <p class="font-body text-body-md text-light-on-surface-variant">{{ \Illuminate\Support\Str::limit($entry->summary, 160) }}</p>
          </article>
        @empty
          <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-xl text-center font-body text-body-md text-light-on-surface-variant">
            Tidak ada berita atau pengumuman yang cocok.
          </div>
        @endforelse

        {{ $items->links() }}
      </div>

      <article class="lg:col-span-6 bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden shadow-sm lg:sticky lg:top-24">
        @if ($featured && $featured->imageUrl)
          <img src="{{ $featured->imageUrl }}" alt="{{ $featured->title }}" class="w-full h-56 object-cover">
        @endif
        <div class="p-gutter-xl flex flex-col gap-gutter-md">
          <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
            <span class="px-2.5 py-1 rounded-sm bg-light-primary-container text-light-on-primary-container font-label text-label-sm">{{ $featured?->typeLabel ?? 'Publikasi' }}</span>
            <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">{{ $featured?->published_at?->translatedFormat('d F Y') ?? '—' }}</span>
          </div>
          <h2 id="detail-title" class="font-headline text-headline-lg text-light-primary text-balance">
            {{ $featured?->title ?? 'Belum ada publikasi' }}
          </h2>
          @if ($featured?->author)
            <div class="flex items-center gap-gutter-sm text-body-sm text-light-on-surface-variant border-b border-light-outline-variant pb-gutter-md">
              <span class="material-symbols-outlined text-body-lg text-light-secondary" aria-hidden="true">person</span>
              <span>{{ $featured->author }}</span>
            </div>
          @endif
          <div class="flex flex-col gap-gutter-md font-body text-body-lg text-light-on-surface text-pretty">
            <p>{{ \Illuminate\Support\Str::limit($featured?->body ?? 'Belum ada konten yang diterbitkan.', 700) }}</p>
          </div>
          @if ($featured)
            <div class="pt-gutter-md border-t border-light-outline-variant">
              <a href="{{ $featured->route }}" class="inline-flex items-center gap-gutter-sm px-gutter-md py-2.5 rounded bg-light-primary-container text-light-on-primary font-label text-label-lg hover:bg-light-primary">
                <span>Baca Detail Lengkap</span>
                <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">arrow_forward</span>
              </a>
            </div>
          @endif
        </div>
      </article>
    </section>
  </main>
@endsection
