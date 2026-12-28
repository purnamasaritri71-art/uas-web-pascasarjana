@extends('layouts.public')

@section('title', ($item->title ?? $item->name) . ' — Sekolah Pascasarjana Universitas Nusantara')

@section('content')
@php
    $displayTitle = $item->title ?? $item->name;
    $rawImage = match ($section) {
        'berita' => $item->thumbnail_url ?? $item->thumbnail,
        'program-studi', 'fasilitas' => $item->image_url ?? $item->image,
        'seminar' => $item->poster_url ?? $item->poster,
        default => null,
    };

    $supabaseUrl = rtrim((string) config('services.supabase.url', env('SUPABASE_URL', '')), '/');
    $bucket = trim((string) config('services.supabase.bucket', env('SUPABASE_BUCKET', 'portal')), '/');

    $imageUrl = null;
    if ($rawImage) {
        if (\Illuminate\Support\Str::startsWith($rawImage, ['http://', 'https://'])) {
            $imageUrl = $rawImage;
        } elseif ($supabaseUrl !== '') {
            $path = ltrim($rawImage, '/');
            if (! \Illuminate\Support\Str::startsWith($path, 'storage/v1/object/public/')) {
                $path = 'storage/v1/object/public/' . $bucket . '/' . $path;
            }
            $imageUrl = $supabaseUrl . '/' . $path;
        }
    }

    $backRoute = match ($section) {
        'berita', 'pengumuman' => route('berita-pengumuman'),
        'program-studi', 'fasilitas' => route('program-studi-fasilitas'),
        'seminar' => route('jadwal-seminar'),
    };
    $mainText = match ($section) {
        'berita' => $item->body,
        'pengumuman' => $item->body,
        'program-studi' => $item->summary,
        'fasilitas' => $item->description,
        'seminar' => $item->summary,
    };
@endphp
<main class="flex-1 bg-light-surface">
    <section class="bg-light-primary-container text-light-on-primary border-b border-light-outline">
      <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-gutter-xl py-gutter-xl flex flex-col gap-gutter-sm">
        <nav aria-label="Breadcrumb" class="font-body text-body-sm text-light-on-primary-container flex items-center gap-1.5">
          <a href="{{ route('home') }}" class="hover:text-gold-bright">Beranda</a>
          <span>/</span>
          <a href="{{ $backRoute }}" class="hover:text-gold-bright">{{ $label }}</a>
          <span>/</span>
          <span class="text-gold-bright">{{ \Illuminate\Support\Str::limit($displayTitle, 50) }}</span>
        </nav>
        <span class="font-label text-label-md text-gold-bright uppercase">{{ $label }}</span>
        <h1 class="font-display text-display-md-mobile lg:text-display-md text-light-on-primary text-balance">{{ $displayTitle }}</h1>
        <div class="flex flex-wrap items-center gap-gutter-md font-body text-body-sm text-light-on-primary-container">
          @if ($section === 'berita' || $section === 'pengumuman')
            <span>{{ $item->published_at?->translatedFormat('d F Y') ?? 'Draf' }}</span>
            @if ($item->user)
              <span>• Oleh {{ $item->user->name }}</span>
            @endif
          @elseif ($section === 'seminar')
            <span>{{ $item->event_date?->translatedFormat('d F Y • H:i') }}</span>
            <span>• {{ $item->location }}</span>
          @elseif ($section === 'program-studi')
            <span>{{ $item->degree }} @if ($item->accreditation) • Akreditasi {{ $item->accreditation }} @endif</span>
          @endif
        </div>
      </div>
    </section>

    <section class="max-w-[900px] mx-auto px-gutter-md lg:px-gutter-xl py-section flex flex-col gap-gutter-lg">
      @if ($imageUrl)
        <img src="{{ $imageUrl }}" alt="{{ $displayTitle }}" class="w-full max-h-[440px] rounded-md object-cover border border-light-outline-variant shadow-sm">
      @endif

      @if ($section === 'seminar')
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md bg-light-surface-container-low rounded-md p-gutter-lg border border-light-outline-variant">
          <div>
            <div class="font-label text-label-sm text-light-on-surface-variant">Pembicara / Penyaji</div>
            <div class="font-label text-label-lg text-light-on-surface">{{ $item->speaker }}</div>
          </div>
          <div>
            <div class="font-label text-label-sm text-light-on-surface-variant">Jenjang</div>
            <div class="font-label text-label-lg text-light-on-surface">{{ $item->degree_level }}</div>
          </div>
          <div>
            <div class="font-label text-label-sm text-light-on-surface-variant">Waktu</div>
            <div class="font-body text-body-md text-light-on-surface tabular-nums">{{ $item->event_date?->translatedFormat('d F Y • H:i') ?? '—' }}</div>
          </div>
          <div>
            <div class="font-label text-label-sm text-light-on-surface-variant">Lokasi</div>
            <div class="font-body text-body-md text-light-on-surface">{{ $item->location }}</div>
          </div>
        </div>
      @endif

      @if ($section === 'program-studi' && $item->requirements)
        <div class="bg-light-surface-container-low rounded-md p-gutter-lg border border-light-outline-variant flex flex-col gap-gutter-xs">
          <h2 class="font-headline text-headline-sm text-light-primary">Syarat Umum</h2>
          @foreach (explode("\n", $item->requirements) as $line)
            @if (trim($line) !== '')
              <p class="font-body text-body-md text-light-on-surface-variant">{{ $line }}</p>
            @endif
          @endforeach
        </div>
      @endif

      <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-xl shadow-sm flex flex-col gap-gutter-md font-body text-body-lg text-light-on-surface text-pretty">
        @foreach (explode("\n", (string) $mainText) as $paragraph)
          @if (trim($paragraph) !== '')
            <p>{{ $paragraph }}</p>
          @endif
        @endforeach
      </article>

      <a href="{{ $backRoute }}" class="inline-flex items-center gap-gutter-sm font-label text-label-lg text-light-primary hover:text-light-secondary">
        <span class="material-symbols-outlined text-body-lg" aria-hidden="true">arrow_back</span>
        <span>Kembali ke {{ $label }}</span>
      </a>
    </section>
  </main>
@endsection
