@extends('layouts.public')

@section('title', ($title ?? 'Halaman') . ' — Sekolah Pascasarjana Universitas Nusantara')

@section('content')
  <main class="flex-1">
    <section class="bg-light-surface">
      <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-gutter-xl py-section-lg">
        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-xl shadow-sm">
          <span class="font-label text-label-md text-light-secondary uppercase">Portal Publik</span>
          <h1 class="font-headline text-headline-lg text-light-primary mt-2">{{ $title ?? 'Halaman' }}</h1>
          <p class="font-body text-body-md text-light-on-surface-variant mt-3">Halaman ini akan tersedia pada tahap pengembangan berikutnya.</p>
          <a href="{{ route('home') }}" class="inline-flex items-center gap-gutter-sm mt-gutter-lg font-label text-label-lg text-light-primary hover:text-light-secondary">
            <span class="material-symbols-outlined text-body-lg" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Beranda</span>
          </a>
        </div>
      </div>
    </section>
  </main>
@endsection
