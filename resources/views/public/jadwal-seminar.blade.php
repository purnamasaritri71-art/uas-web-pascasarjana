@extends('layouts.public')

@section('title', 'Jadwal & Detail Seminar — Sekolah Pascasarjana Universitas Nusantara')

@section('content')
<main class="flex-1">
    <!-- Page Header -->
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
          <div data-dynamic-placeholder="laravel-db" class="bg-light-primary border border-gold rounded-md px-gutter-md py-3 flex flex-col gap-1.5">
            <div class="flex items-center gap-gutter-md">
              <div>
                <div data-stat="agenda-bulan-ini" class="font-headline text-headline-md text-gold-bright tabular-nums">12</div>
                <div class="font-body text-body-sm text-light-on-primary-container">Agenda Bulan Ini</div>
              </div>
              <div class="w-px h-8 bg-light-outline"></div>
              <div>
                <div data-stat="promosi-doktor" class="font-headline text-headline-md text-gold-bright tabular-nums">4</div>
                <div class="font-body text-body-sm text-light-on-primary-container">Promosi Doktor</div>
              </div>
            </div>
            <div class="font-label text-label-sm text-gold-bright/90 flex items-center gap-1">
              <span class="material-symbols-outlined text-body-sm" aria-hidden="true">database</span>
              <span>Data contoh — siap dihubungkan ke database</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Filter Controls -->
    <section class="bg-light-surface-container-lowest border-b border-light-outline-variant">
      <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-gutter-xl py-gutter-md grid grid-cols-1 md:grid-cols-12 gap-gutter-md items-end">
        <div class="md:col-span-5">
          <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-light-on-surface">Cari Mahasiswa / Judul</span>
            <div class="relative flex items-center">
              <span class="material-symbols-outlined absolute left-3 text-light-on-surface-variant text-headline-sm pointer-events-none" aria-hidden="true">search</span>
              <input id="seminar-search" type="search" placeholder="Nama mahasiswa, NIM, atau topik..." class="w-full pl-10 pr-gutter-md py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary">
            </div>
          </label>
        </div>
        <div class="md:col-span-3">
          <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-light-on-surface">Jenis Seminar</span>
            <select id="filter-jenis" class="w-full px-gutter-md py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary">
              <option value="semua">Semua Jenis</option>
              <option value="promosi">Promosi Doktor (S3)</option>
              <option value="hasil">Seminar Hasil</option>
              <option value="proposal">Seminar Proposal</option>
            </select>
          </label>
        </div>
        <div class="md:col-span-4 flex flex-wrap items-center gap-gutter-sm">
          <button type="button" data-jenjang="semua" class="sem-jenjang-btn px-gutter-md py-2 rounded bg-light-primary-container text-light-on-primary font-label text-label-md cursor-pointer">Semua</button>
          <button type="button" data-jenjang="s2" class="sem-jenjang-btn px-gutter-md py-2 rounded bg-light-surface-container-low text-light-on-surface font-label text-label-md cursor-pointer">S2 Magister</button>
          <button type="button" data-jenjang="s3" class="sem-jenjang-btn px-gutter-md py-2 rounded bg-light-surface-container-low text-light-on-surface font-label text-label-md cursor-pointer">S3 Doktor</button>
        </div>
      </div>
    </section>

    <!-- Main Split: Schedule List (7 cols) + Detail Seminar Panel (5 cols) -->
    <section class="max-w-[1280px] mx-auto px-gutter-md lg:px-gutter-xl py-section grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
      <!-- Daftar Jadwal Seminar -->
      <div class="lg:col-span-7 flex flex-col gap-gutter-md" id="seminar-list">
        <div id="seminar-filter-status" class="flex flex-wrap items-center justify-between gap-gutter-sm px-1">
          <span id="seminar-count-label" class="font-body text-body-sm text-light-on-surface-variant tabular-nums">Menampilkan 4 dari 4 jadwal</span>
          <button id="reset-filter-top" type="button" hidden class="font-label text-label-md text-light-primary hover:underline cursor-pointer">Reset Filter</button>
        </div>
        <article data-seminar="1" data-jenjang="s3" data-jenis="promosi" class="seminar-item bg-light-surface-container-lowest border-2 border-light-primary rounded-md p-gutter-lg shadow-sm cursor-pointer transition-colors duration-state-change">
          <div class="flex flex-wrap items-center justify-between gap-gutter-sm mb-gutter-xs">
            <div class="flex items-center gap-gutter-xs">
              <span class="px-2.5 py-0.5 rounded-sm bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Promosi Doktor (S3)</span>
              <span class="px-2.5 py-0.5 rounded-sm bg-success-container text-on-success-container font-label text-label-sm">Terbuka</span>
            </div>
            <span class="font-mono text-mono-md text-light-primary tabular-nums">24 Des 2026 • 09.00 WIB</span>
          </div>
          <h2 class="font-headline text-headline-sm text-light-on-surface mb-1">Model Ketahanan Ekosistem Pesisir Berbasis Tata Kelola Kolaboratif</h2>
          <div class="flex flex-wrap items-center gap-gutter-md font-body text-body-sm text-light-on-surface-variant">
            <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-body-md" aria-hidden="true">person</span> Raka Pratama, M.Si.</span>
            <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-body-md" aria-hidden="true">school</span> S3 Ilmu Lingkungan</span>
            <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-body-md" aria-hidden="true">location_on</span> Auditorium Lt. 3</span>
          </div>
        </article>

        <article data-seminar="2" data-jenjang="s2" data-jenis="hasil" class="seminar-item bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg shadow-sm hover:border-light-primary cursor-pointer transition-colors duration-state-change">
          <div class="flex flex-wrap items-center justify-between gap-gutter-sm mb-gutter-xs">
            <div class="flex items-center gap-gutter-xs">
              <span class="px-2.5 py-0.5 rounded-sm bg-light-primary-container text-light-on-primary-container font-label text-label-sm">Seminar Hasil (S2)</span>
              <span class="px-2.5 py-0.5 rounded-sm bg-success-container text-on-success-container font-label text-label-sm">Terjadwal</span>
            </div>
            <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">26 Des 2026 • 13.00 WIB</span>
          </div>
          <h2 class="font-headline text-headline-sm text-light-on-surface mb-1">Evaluasi Transformasi Digital Manajemen Sekolah Menengah</h2>
          <div class="flex flex-wrap items-center gap-gutter-md font-body text-body-sm text-light-on-surface-variant">
            <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-body-md" aria-hidden="true">person</span> Siti Rahmawati, S.Pd.</span>
            <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-body-md" aria-hidden="true">school</span> S2 Manajemen Pendidikan</span>
            <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-body-md" aria-hidden="true">location_on</span> Ruang Sidang 204</span>
          </div>
        </article>

        <article data-seminar="3" data-jenjang="s3" data-jenis="proposal" class="seminar-item bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg shadow-sm hover:border-light-primary cursor-pointer transition-colors duration-state-change">
          <div class="flex flex-wrap items-center justify-between gap-gutter-sm mb-gutter-xs">
            <div class="flex items-center gap-gutter-xs">
              <span class="px-2.5 py-0.5 rounded-sm bg-success-container text-on-success-container font-label text-label-sm">Seminar Proposal (S3)</span>
            </div>
            <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">29 Des 2026 • 10.00 WIB</span>
          </div>
          <h2 class="font-headline text-headline-sm text-light-on-surface mb-1">Dinamika Ekonomi Sirkular pada Kawasan Industri Menengah</h2>
          <div class="flex flex-wrap items-center gap-gutter-md font-body text-body-sm text-light-on-surface-variant">
            <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-body-md" aria-hidden="true">person</span> Drs. Agus Setiawan, M.M.</span>
            <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-body-md" aria-hidden="true">school</span> S3 Studi Pembangunan</span>
            <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-body-md" aria-hidden="true">location_on</span> Ruang Sidang 102</span>
          </div>
        </article>

        <article data-seminar="4" data-jenjang="s2" data-jenis="proposal" class="seminar-item bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg shadow-sm hover:border-light-primary cursor-pointer transition-colors duration-state-change">
          <div class="flex flex-wrap items-center justify-between gap-gutter-sm mb-gutter-xs">
            <div class="flex items-center gap-gutter-xs">
              <span class="px-2.5 py-0.5 rounded-sm bg-light-primary-container text-light-on-primary-container font-label text-label-sm">Seminar Proposal (S2)</span>
            </div>
            <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">30 Des 2026 • 14.00 WIB</span>
          </div>
          <h2 class="font-headline text-headline-sm text-light-on-surface mb-1">Ketahanan Infrastruktur Pangan Wilayah Kepulauan</h2>
          <div class="flex flex-wrap items-center gap-gutter-md font-body text-body-sm text-light-on-surface-variant">
            <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-body-md" aria-hidden="true">person</span> Nadia Putri, S.T.</span>
            <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-body-md" aria-hidden="true">school</span> S2 Ketahanan Nasional</span>
            <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-body-md" aria-hidden="true">location_on</span> Ruang Sidang 201</span>
          </div>
        </article>

        <!-- Empty State Pencarian & Filter -->
        <div id="seminar-empty-state" hidden class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
          <div class="w-12 h-12 rounded-full bg-light-surface-container-low text-light-on-surface-variant flex items-center justify-center">
            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">event_busy</span>
          </div>
          <h3 class="font-headline text-headline-sm text-light-on-surface">Tidak Ada Jadwal Seminar yang Sesuai</h3>
          <p class="font-body text-body-md text-light-on-surface-variant max-w-md">
            Coba ubah kata kunci pencarian, jenis seminar, atau filter jenjang S2/S3 untuk melihat agenda lainnya.
          </p>
          <button id="reset-filter-empty" type="button" class="mt-gutter-xs inline-flex items-center gap-gutter-xs px-gutter-md py-2 rounded bg-light-primary-container text-light-on-primary font-label text-label-md hover:bg-light-primary transition-colors cursor-pointer">
            <span class="material-symbols-outlined text-body-lg" aria-hidden="true">restart_alt</span>
            <span>Tampilkan Semua Jadwal</span>
          </button>
        </div>
      </div>

      <!-- Detail Seminar Panel -->
      <aside class="lg:col-span-5 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-xl shadow-sm lg:sticky lg:top-24 flex flex-col gap-gutter-md">
        <div class="flex items-center justify-between gap-gutter-sm border-b border-light-outline-variant pb-gutter-sm">
          <span class="font-label text-label-md text-light-secondary uppercase">Detail Seminar</span>
          <span id="sem-nim" class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">NIM: 23/519842/PSP/014</span>
        </div>

        <h2 id="sem-title" class="font-headline text-headline-md text-light-primary text-balance">
          Model Ketahanan Ekosistem Pesisir Berbasis Tata Kelola Kolaboratif
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-sm bg-light-surface-container-low rounded p-gutter-md">
          <div>
            <div class="font-label text-label-sm text-light-on-surface-variant">Promovendus / Penyaji</div>
            <div id="sem-presenter" class="font-label text-label-lg text-light-on-surface">Raka Pratama, M.Si.</div>
          </div>
          <div>
            <div class="font-label text-label-sm text-light-on-surface-variant">Waktu &amp; Tempat</div>
            <div id="sem-when" class="font-body text-body-md text-light-on-surface tabular-nums">24 Des 2026 • 09.00 WIB • Auditorium Lt. 3</div>
          </div>
        </div>

        <div class="flex flex-col gap-gutter-xs">
          <h3 class="font-label text-label-md text-light-on-surface">Tim Promotor &amp; Penguji</h3>
          <ul id="sem-examiners" class="font-body text-body-md text-light-on-surface-variant flex flex-col gap-1">
            <li> •  Promotor: Prof. Dr. Siti Aminah</li>
            <li> •  Ko-Promotor: Dr. Ratna Kusuma, M.Si.</li>
            <li> •  Penguji Eksternal: Prof. Dr. Ir. Darmawan (UGM)</li>
          </ul>
        </div>

        <div class="flex flex-col gap-gutter-xs">
          <h3 class="font-label text-label-md text-light-on-surface">Ringkasan Abstrak</h3>
          <p id="sem-abstract" class="font-body text-body-md text-light-on-surface-variant text-pretty">
            Penelitian ini merumuskan model tata kelola kolaboratif antara pemerintah daerah, masyarakat nelayan, dan akademisi untuk meningkatkan ketahanan ekosistem mangrove serta mengurangi kerentanan abrasi di wilayah pesisir selatan Jawa.
          </p>
        </div>

        <div class="pt-gutter-sm border-t border-light-outline-variant flex flex-col sm:flex-row items-stretch sm:items-center gap-gutter-sm">
          <!-- COMPONENT: button-primary -->
          <button id="btn-daftar-hadir" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="button" class="w-full sm:w-auto sm:flex-1 inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded bg-light-primary-container text-light-on-primary font-label text-label-lg hover:bg-light-primary transition-colors duration-state-change cursor-pointer">
            <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">event_available</span>
            <span data-design-text-token="label-lg">Daftar Hadir Peserta</span>
          </button>
          <button id="btn-ringkasan-pdf" type="button" class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change cursor-pointer">
            <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">description</span>
            <span>Ringkasan PDF</span>
          </button>
        </div>

        <div id="seminar-action-feedback" hidden class="rounded border border-light-outline-variant bg-light-surface-container-low p-gutter-md flex flex-col gap-gutter-sm"></div>
      </aside>
    </section>
  </main>
@endsection

@push('scripts')
<script>
</script>
@endpush


