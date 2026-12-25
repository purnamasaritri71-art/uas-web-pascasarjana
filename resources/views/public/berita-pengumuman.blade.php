@extends('layouts.public')

@section('title', 'Berita & Pengumuman — Sekolah Pascasarjana Universitas Nusantara')

@section('content')
<main class="flex-1">
    <!-- Page Header -->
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

    <!-- Filter & Search Bar -->
    <section class="bg-light-surface-container-lowest border-b border-light-outline-variant">
      <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-gutter-xl py-gutter-md flex flex-col md:flex-row md:items-center justify-between gap-gutter-md">
        <div class="flex flex-wrap items-center gap-gutter-sm" role="tablist" aria-label="Kategori Publikasi">
          <button type="button" data-filter="semua" class="filter-tab px-gutter-md py-2 rounded-full bg-light-primary-container text-light-on-primary font-label text-label-md cursor-pointer">Semua</button>
          <button type="button" data-filter="berita" class="filter-tab px-gutter-md py-2 rounded-full bg-light-surface-container-low text-light-on-surface hover:bg-light-surface-container font-label text-label-md cursor-pointer">Berita Kampus</button>
          <button type="button" data-filter="pengumuman" class="filter-tab px-gutter-md py-2 rounded-full bg-light-surface-container-low text-light-on-surface hover:bg-light-surface-container font-label text-label-md cursor-pointer">Pengumuman Resmi</button>
        </div>
        <div class="w-full md:w-80">
          <!-- COMPONENT: input-field-search -->
          <label data-component-id="input-field-search" data-component-type="input-field" data-component-variant="search" class="flex flex-col gap-gutter-xs">
            <span class="sr-only font-label text-label-md" data-design-text-token="label-md">Cari berita atau pengumuman</span>
            <div class="relative flex items-center">
              <span class="material-symbols-outlined absolute left-3 text-light-on-surface-variant text-headline-sm pointer-events-none" aria-hidden="true">search</span>
              <input id="search-news" type="search" placeholder="Cari judul berita atau pengumuman..." class="w-full pl-10 pr-gutter-md py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
            </div>
          </label>
        </div>
      </div>
    </section>

    <!-- Split Layout: Daftar (7 cols) + Detail Pembaca (5 cols) -->
    <section class="max-w-[1280px] mx-auto px-gutter-md lg:px-gutter-xl py-section grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
      <!-- Daftar Artikel -->
      <div class="lg:col-span-6 flex flex-col gap-gutter-md" id="article-list" data-dynamic-placeholder="laravel-db" data-laravel-loop="berita_pengumuman">
        <article data-category="berita" data-article="1" class="article-item bg-light-surface-container-lowest border-2 border-light-primary rounded-md p-gutter-lg shadow-sm cursor-pointer transition-colors duration-state-change">
          <div class="flex items-center justify-between gap-gutter-sm mb-gutter-xs">
            <span class="px-2.5 py-0.5 rounded-sm bg-light-primary-container text-light-on-primary-container font-label text-label-sm">Berita</span>
            <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">22 Des 2026</span>
          </div>
          <h2 class="font-headline text-headline-sm text-light-on-surface mb-1">Simposium Nasional Riset Berkelanjutan 2026 Dibuka</h2>
          <p class="font-body text-body-md text-light-on-surface-variant">Lebih dari 180 peneliti pascasarjana mempresentasikan temuan lintas disiplin di Auditorium Utama Universitas Nusantara.</p>
        </article>

        <article data-category="pengumuman" data-article="2" class="article-item bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg shadow-sm hover:border-light-primary cursor-pointer transition-colors duration-state-change">
          <div class="flex items-center justify-between gap-gutter-sm mb-gutter-xs">
            <span class="px-2.5 py-0.5 rounded-sm bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Pengumuman</span>
            <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">24 Des 2026</span>
          </div>
          <h2 class="font-headline text-headline-sm text-light-on-surface mb-1">Pendaftaran Yudisium Periode Februari 2027 Dibuka</h2>
          <p class="font-body text-body-md text-light-on-surface-variant">Mahasiswa Magister dan Doktor yang telah menyelesaikan revisi tugas akhir dapat mengunggah berkas yudisium hingga 20 Januari 2027.</p>
        </article>

        <article data-category="berita" data-article="3" class="article-item bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg shadow-sm hover:border-light-primary cursor-pointer transition-colors duration-state-change">
          <div class="flex items-center justify-between gap-gutter-sm mb-gutter-xs">
            <span class="px-2.5 py-0.5 rounded-sm bg-light-primary-container text-light-on-primary-container font-label text-label-sm">Berita</span>
            <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">18 Des 2026</span>
          </div>
          <h2 class="font-headline text-headline-sm text-light-on-surface mb-1">Akses Jurnal Internasional Terindeks Diperluas untuk S2 &amp; S3</h2>
          <p class="font-body text-body-md text-light-on-surface-variant">Perpustakaan Pascasarjana menambah 12 pangkalan data ilmiah bereputasi guna mendukung publikasi tesis dan disertasi.</p>
        </article>

        <article data-category="pengumuman" data-article="4" class="article-item bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg shadow-sm hover:border-light-primary cursor-pointer transition-colors duration-state-change">
          <div class="flex items-center justify-between gap-gutter-sm mb-gutter-xs">
            <span class="px-2.5 py-0.5 rounded-sm bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Pengumuman</span>
            <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">15 Des 2026</span>
          </div>
          <h2 class="font-headline text-headline-sm text-light-on-surface mb-1">Pembukaan Hibah Riset Disertasi &amp; Tesis Tahun Anggaran 2027</h2>
          <p class="font-body text-body-md text-light-on-surface-variant">Pengajuan proposal hibah penelitian kompetitif internal dibuka bagi mahasiswa aktif semester 3 ke atas.</p>
        </article>
      </div>

      <!-- Detail Berita / Pengumuman -->
      <article id="detail-panel" class="lg:col-span-6 bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden shadow-sm lg:sticky lg:top-24">
        <img id="detail-img" src="https://picsum.photos/seed/berita-simposium/1200/420" alt="Ilustrasi berita" class="w-full h-56 object-cover">
        <div class="p-gutter-xl flex flex-col gap-gutter-md">
          <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
            <span id="detail-badge" class="px-2.5 py-1 rounded-sm bg-light-primary-container text-light-on-primary-container font-label text-label-sm">Berita Kampus</span>
            <span id="detail-date" class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">22 Desember 2026</span>
          </div>
          <h2 id="detail-title" class="font-headline text-headline-lg text-light-primary text-balance">
            Simposium Nasional Riset Berkelanjutan 2026 Dibuka
          </h2>
          <div class="flex items-center gap-gutter-sm text-body-sm text-light-on-surface-variant border-b border-light-outline-variant pb-gutter-md">
            <span class="material-symbols-outlined text-body-lg text-light-secondary" aria-hidden="true">person</span>
            <span>Humas Sekolah Pascasarjana</span>
          </div>
          <div id="detail-body" class="flex flex-col gap-gutter-md font-body text-body-lg text-light-on-surface text-pretty">
            <p>
              Sekolah Pascasarjana Universitas Nusantara resmi membuka Simposium Nasional Riset Berkelanjutan 2026 di Auditorium Lantai 3. Kegiatan tahunan ini mempertemukan 184 mahasiswa Magister dan Doktor bersama dosen pembimbing serta mitra riset industri.
            </p>
            <p>
              Dalam sambutannya, Direktur Sekolah Pascasarjana menekankan pentingnya hilirisasi hasil tesis dan disertasi agar mampu memberikan rekomendasi kebijakan berbasis bukti bagi pemerintah daerah dan sektor publik.
            </p>
          </div>
          <div class="pt-gutter-md border-t border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
            <span id="detail-attachment" class="font-body text-body-sm text-light-on-surface-variant">Lampiran: Prosiding_Simposium_2026.pdf</span>
            <!-- COMPONENT: button-primary -->
            <a id="detail-download-link" href="https://repository.universitas-nusantara.ac.id/lampiran/prosiding-simposium-2026.pdf" target="_blank" rel="noopener noreferrer" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded bg-light-primary-container text-light-on-primary font-label text-label-lg hover:bg-light-primary transition-colors duration-state-change cursor-pointer">
              <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">download</span>
              <span data-design-text-token="label-lg">Unduh Dokumen</span>
            </a>
          </div>
        </div>
      </article>
    </section>
  </main>
@endsection

@push('scripts')

@endpush
