@extends('layouts.public')

@section('title', 'Program Studi & Fasilitas — Sekolah Pascasarjana Universitas Nusantara')

@section('content')
<main class="flex-1">
    <!-- Page Header -->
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

    <!-- Program Studi Section -->
    <section class="max-w-[1280px] mx-auto px-gutter-md lg:px-gutter-xl py-section flex flex-col gap-gutter-lg">
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-gutter-md border-b border-light-outline-variant pb-gutter-md">
        <div>
          <span class="font-label text-label-md text-light-secondary uppercase">Katalog Akademik</span>
          <h2 class="font-headline text-headline-lg text-light-primary">Program Studi Pascasarjana</h2>
        </div>
        <div class="flex flex-wrap items-center gap-gutter-sm">
          <button type="button" data-jenjang="semua" class="jenjang-tab px-gutter-md py-2 rounded-full bg-light-primary-container text-light-on-primary font-label text-label-md cursor-pointer">Semua Jenjang</button>
          <button type="button" data-jenjang="s2" class="jenjang-tab px-gutter-md py-2 rounded-full bg-light-surface-container-low text-light-on-surface hover:bg-light-surface-container font-label text-label-md cursor-pointer">Magister (S2)</button>
          <button type="button" data-jenjang="s3" class="jenjang-tab px-gutter-md py-2 rounded-full bg-light-surface-container-low text-light-on-surface hover:bg-light-surface-container font-label text-label-md cursor-pointer">Doktor (S3)</button>
        </div>
      </div>

      <div data-dynamic-placeholder="laravel-db" data-laravel-loop="program_studi" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch" id="prodi-grid">
        <!-- S2 Cards -->
        <article data-jenjang="s2" data-component-id="card-action" data-component-type="card" data-component-variant="action" class="prodi-card bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col justify-between gap-gutter-md h-full">
          <div class="flex flex-col gap-gutter-sm">
            <header class="flex flex-col gap-gutter-xs">
              <div class="flex items-center justify-between gap-2">
                <span class="px-2.5 py-0.5 rounded-sm bg-light-primary-container text-light-on-primary-container font-label text-label-sm">Magister (S2)</span>
                <span class="px-2.5 py-0.5 rounded-sm bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Unggul</span>
              </div>
              <h3 class="font-headline text-headline-sm text-light-on-surface pt-1" data-design-text-token="headline-sm">Magister Ilmu Lingkungan</h3>
              <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Ketua Prodi: Dr. Ratna Kusuma, M.Si.</p>
            </header>
            <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">Membekali lulusan dengan keahlian audit lingkungan, ekologi terapan, dan kebijakan mitigasi perubahan iklim.</p>
          </div>
          <footer class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between">
            <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">36 SKS • 4 Smt</span>
            <a href="https://siakad.universitas-nusantara.ac.id/kurikulum/s2-ilmu-lingkungan" target="_blank" rel="noopener noreferrer" class="font-label text-label-lg text-light-primary hover:text-light-secondary">Kurikulum</a>
          </footer>
        </article>

        <article data-jenjang="s2" data-component-id="card-action" data-component-type="card" data-component-variant="action" class="prodi-card bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col justify-between gap-gutter-md h-full">
          <div class="flex flex-col gap-gutter-sm">
            <header class="flex flex-col gap-gutter-xs">
              <div class="flex items-center justify-between gap-2">
                <span class="px-2.5 py-0.5 rounded-sm bg-light-primary-container text-light-on-primary-container font-label text-label-sm">Magister (S2)</span>
                <span class="px-2.5 py-0.5 rounded-sm bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Unggul</span>
              </div>
              <h3 class="font-headline text-headline-sm text-light-on-surface pt-1" data-design-text-token="headline-sm">Magister Manajemen Pendidikan</h3>
              <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Ketua Prodi: Dr. Hadi Prasetyo, M.Pd.</p>
            </header>
            <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">Fokus pada kepemimpinan pendidikan tinggi, tata kelola sistem penjaminan mutu, dan inovasi pembelajaran.</p>
          </div>
          <footer class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between">
            <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">38 SKS • 4 Smt</span>
            <a href="https://siakad.universitas-nusantara.ac.id/kurikulum/s2-manajemen-pendidikan" target="_blank" rel="noopener noreferrer" class="font-label text-label-lg text-light-primary hover:text-light-secondary">Kurikulum</a>
          </footer>
        </article>

        <article data-jenjang="s2" data-component-id="card-action" data-component-type="card" data-component-variant="action" class="prodi-card bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col justify-between gap-gutter-md h-full">
          <div class="flex flex-col gap-gutter-sm">
            <header class="flex flex-col gap-gutter-xs">
              <div class="flex items-center justify-between gap-2">
                <span class="px-2.5 py-0.5 rounded-sm bg-light-primary-container text-light-on-primary-container font-label text-label-sm">Magister (S2)</span>
                <span class="px-2.5 py-0.5 rounded-sm bg-success-container text-on-success-container font-label text-label-sm">Baik Sekali</span>
              </div>
              <h3 class="font-headline text-headline-sm text-light-on-surface pt-1" data-design-text-token="headline-sm">Magister Ketahanan Nasional</h3>
              <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Ketua Prodi: Dr. Ahmad Fauzi, M.Si.</p>
            </header>
            <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">Analisis strategis ketahanan pangan, energi, dan keamanan siber dalam perspektif geopolitik modern.</p>
          </div>
          <footer class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between">
            <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">40 SKS • 4 Smt</span>
            <a href="https://siakad.universitas-nusantara.ac.id/kurikulum/s2-ketahanan-nasional" target="_blank" rel="noopener noreferrer" class="font-label text-label-lg text-light-primary hover:text-light-secondary">Kurikulum</a>
          </footer>
        </article>

        <!-- S3 Cards -->
        <article data-jenjang="s3" data-component-id="card-action" data-component-type="card" data-component-variant="action" class="prodi-card bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col justify-between gap-gutter-md h-full">
          <div class="flex flex-col gap-gutter-sm">
            <header class="flex flex-col gap-gutter-xs">
              <div class="flex items-center justify-between gap-2">
                <span class="px-2.5 py-0.5 rounded-sm bg-navy text-light-on-primary font-label text-label-sm">Doktor (S3)</span>
                <span class="px-2.5 py-0.5 rounded-sm bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Unggul</span>
              </div>
              <h3 class="font-headline text-headline-sm text-light-on-surface pt-1" data-design-text-token="headline-sm">Doktor Studi Pembangunan</h3>
              <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Ketua Prodi: Prof. Dr. Wahyu Nugroho</p>
            </header>
            <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">Program riset doktoral yang menghasilkan teori dan model kebijakan pembangunan ekonomi daerah berkelanjutan.</p>
          </div>
          <footer class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between">
            <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">44 SKS • 6 Smt</span>
            <a href="https://siakad.universitas-nusantara.ac.id/kurikulum/s3-studi-pembangunan" target="_blank" rel="noopener noreferrer" class="font-label text-label-lg text-light-primary hover:text-light-secondary">Kurikulum</a>
          </footer>
        </article>

        <article data-jenjang="s3" data-component-id="card-action" data-component-type="card" data-component-variant="action" class="prodi-card bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col justify-between gap-gutter-md h-full">
          <div class="flex flex-col gap-gutter-sm">
            <header class="flex flex-col gap-gutter-xs">
              <div class="flex items-center justify-between gap-2">
                <span class="px-2.5 py-0.5 rounded-sm bg-navy text-light-on-primary font-label text-label-sm">Doktor (S3)</span>
                <span class="px-2.5 py-0.5 rounded-sm bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Unggul</span>
              </div>
              <h3 class="font-headline text-headline-sm text-light-on-surface pt-1" data-design-text-token="headline-sm">Doktor Ilmu Lingkungan</h3>
              <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Ketua Prodi: Prof. Dr. Siti Aminah</p>
            </header>
            <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">Penelitian tingkat lanjut pada restorasi ekosistem, bioteknologi lingkungan, dan rekayasa ekologis.</p>
          </div>
          <footer class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between">
            <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">46 SKS • 6 Smt</span>
            <a href="https://siakad.universitas-nusantara.ac.id/kurikulum/s3-ilmu-lingkungan" target="_blank" rel="noopener noreferrer" class="font-label text-label-lg text-light-primary hover:text-light-secondary">Kurikulum</a>
          </footer>
        </article>

        <article data-jenjang="s3" data-component-id="card-action" data-component-type="card" data-component-variant="action" class="prodi-card bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col justify-between gap-gutter-md h-full">
          <div class="flex flex-col gap-gutter-sm">
            <header class="flex flex-col gap-gutter-xs">
              <div class="flex items-center justify-between gap-2">
                <span class="px-2.5 py-0.5 rounded-sm bg-navy text-light-on-primary font-label text-label-sm">Doktor (S3)</span>
                <span class="px-2.5 py-0.5 rounded-sm bg-success-container text-on-success-container font-label text-label-sm">Baik Sekali</span>
              </div>
              <h3 class="font-headline text-headline-sm text-light-on-surface pt-1" data-design-text-token="headline-sm">Doktor Kepemimpinan &amp; Kebijakan</h3>
              <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Ketua Prodi: Prof. Dr. Budi Santoso</p>
            </header>
            <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">Kajian doktoral tata kelola publik, inovasi birokrasi, dan kepemimpinan strategis lintas sektor.</p>
          </div>
          <footer class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between">
            <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">44 SKS • 6 Smt</span>
            <a href="https://siakad.universitas-nusantara.ac.id/kurikulum/s3-kepemimpinan-kebijakan" target="_blank" rel="noopener noreferrer" class="font-label text-label-lg text-light-primary hover:text-light-secondary">Kurikulum</a>
          </footer>
        </article>
      </div>
    </section>

    <!-- Fasilitas Section -->
    <section id="fasilitas" class="bg-light-surface-container-low border-t border-light-outline-variant">
      <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-gutter-xl py-section flex flex-col gap-gutter-lg">
        <div>
          <span class="font-label text-label-md text-light-secondary uppercase">Infrastruktur Akademik</span>
          <h2 class="font-headline text-headline-lg text-light-primary">Fasilitas Sekolah Pascasarjana</h2>
        </div>

        <div data-dynamic-placeholder="laravel-db" data-laravel-loop="fasilitas" class="grid grid-cols-1 lg:grid-cols-3 gap-gutter-lg items-stretch">
          <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col h-full">
            <img src="https://picsum.photos/seed/psf-1/800/500" alt="Perpustakaan Riset Pascasarjana" class="h-52 w-full object-cover" data-stitch-original-src="79573d5b38451c13===../../images/fasilitas_perpustakaan.jpg">
            <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
              <div class="flex items-center justify-between">
                <span class="font-label text-label-md text-light-secondary">Gedung Utama Lt. 2</span>
                <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">120 Kursi</span>
              </div>
              <h3 class="font-headline text-headline-sm text-light-on-surface">Perpustakaan Riset &amp; Ruang Baca</h3>
              <p class="font-body text-body-md text-light-on-surface-variant">Dilengkapi bilik diskusi kedap suara, akses penuh Scopus/ScienceDirect, dan layanan konsultasi sitasi.</p>
            </div>
          </article>

          <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col h-full">
            <img src="https://picsum.photos/seed/psf-1/800/500" alt="Laboratorium Analisis Terpadu" class="h-52 w-full object-cover" data-stitch-original-src="3b1c912b98ec1f47===../../images/fasilitas_laboratorium.jpg">
            <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
              <div class="flex items-center justify-between">
                <span class="font-label text-label-md text-light-secondary">Sayap Riset Lt. 1</span>
                <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">40 Stasiun</span>
              </div>
              <h3 class="font-headline text-headline-sm text-light-on-surface">Laboratorium Analisis Terpadu</h3>
              <p class="font-body text-body-md text-light-on-surface-variant">Mendukung pengujian kualitas air, tanah, pemodelan GIS, serta pengolahan data statistik berkinerja tinggi.</p>
            </div>
          </article>

          <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col h-full">
            <img src="https://picsum.photos/seed/psf-1/800/500" alt="Auditorium Promosi Doktor" class="h-52 w-full object-cover" data-stitch-original-src="5b70087e739543b3===../../images/fasilitas_auditorium.jpg">
            <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
              <div class="flex items-center justify-between">
                <span class="font-label text-label-md text-light-secondary">Gedung Utama Lt. 3</span>
                <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">180 Kursi</span>
              </div>
              <h3 class="font-headline text-headline-sm text-light-on-surface">Auditorium Sidang Promosi</h3>
              <p class="font-body text-body-md text-light-on-surface-variant">Ruang resmi penyelenggaraan ujian terbuka promosi doktor, kuliah umum, dan konferensi internasional.</p>
            </div>
          </article>
        </div>
      </div>
    </section>
  </main>
@endsection

