@extends('layouts.public')

@section('title', 'Beranda — Sekolah Pascasarjana Universitas Nusantara')

@section('content')
  <main class="flex-1">
    <!-- 1. Hero Section -->
    <section class="relative bg-light-primary text-light-on-primary overflow-hidden">
      <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-gutter-xl py-section lg:py-section-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
        <div class="lg:col-span-7 flex flex-col gap-gutter-md">
          <div>
            <span data-component-id="badge-gold" data-component-type="badge" data-component-variant="status" role="status" class="inline-flex items-center px-2.5 py-1 rounded-sm bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">
              <span data-design-text-token="label-sm">Akreditasi Unggul BAN-PT</span>
            </span>
          </div>
          <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-on-primary text-balance">
            Pusat Keunggulan Riset Lintas Disiplin Magister &amp; Doktor
          </h1>
          <p class="font-body text-body-lg text-light-on-primary-container max-w-prose text-pretty">
            Sekolah Pascasarjana Universitas Nusantara membina pemimpin akademik, peneliti, dan praktisi profesional melalui kurikulum berbasis riset yang relevan dengan tantangan nasional dan global.
          </p>
          <div class="flex flex-wrap items-center gap-gutter-md pt-gutter-sm">
            <a href="{{ route('program-studi-fasilitas') }}" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-gold-bright text-light-on-secondary-container font-label text-label-lg hover:bg-gold transition-colors duration-state-change">
              <span data-design-text-token="label-lg">Jelajahi Program S2 &amp; S3</span>
            </a>
            <a href="{{ route('jadwal-seminar') }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded border border-light-on-primary-container text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
              <span>Lihat Jadwal Seminar</span>
            </a>
          </div>

          <div class="grid grid-cols-3 gap-gutter-md pt-gutter-lg border-t border-light-outline mt-gutter-sm">
            <div>
              <div class="font-headline text-headline-lg text-gold-bright tabular-nums">14</div>
              <div class="font-body text-body-sm text-light-on-primary-container">Program S2 &amp; S3</div>
            </div>
            <div>
              <div class="font-headline text-headline-lg text-gold-bright tabular-nums">1.840</div>
              <div class="font-body text-body-sm text-light-on-primary-container">Mahasiswa Aktif</div>
            </div>
            <div>
              <div class="font-headline text-headline-lg text-gold-bright tabular-nums">128</div>
              <div class="font-body text-body-sm text-light-on-primary-container">Dosen &amp; Promotor</div>
            </div>
          </div>
        </div>

        <div class="lg:col-span-5 relative">
          <div class="absolute -top-4 -right-4 w-24 h-24 border-t-2 border-r-2 border-gold-bright hidden lg:block" aria-hidden="true"></div>
          <div class="absolute -bottom-4 -left-4 w-24 h-24 border-b-2 border-l-2 border-gold-bright hidden lg:block" aria-hidden="true"></div>
          <figure class="relative bg-light-surface-container-high border border-light-outline rounded-md overflow-hidden shadow-sm">
            <img src="https://picsum.photos/seed/pascasarjana-kampus/800/600" alt="Gedung utama Sekolah Pascasarjana Universitas Nusantara dengan suasana akademik yang tenang" class="w-full h-[280px] sm:h-[360px] lg:h-[420px] object-cover" width="800" height="600">
            <figcaption class="bg-light-surface-container-lowest text-light-on-surface border-t border-light-outline-variant px-gutter-md py-gutter-sm font-body text-body-sm">
              Gedung Pascasarjana Universitas Nusantara — Pusat kegiatan akademik dan riset.
            </figcaption>
          </figure>
        </div>
      </div>
    </section>

    <!-- 2. Sambutan Pimpinan Sekolah Pascasarjana -->
    <section class="bg-light-surface-container-lowest border-b border-light-outline-variant">
      <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-gutter-xl py-section grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
        <div class="lg:col-span-4">
          <figure class="bg-light-surface-container-low border border-light-outline-variant rounded-md overflow-hidden shadow-sm">
            <img src="https://picsum.photos/seed/direktur-sps/600/750" alt="Foto resmi Direktur Sekolah Pascasarjana Universitas Nusantara" class="w-full h-[360px] sm:h-[420px] object-cover" width="600" height="750">
            <figcaption class="bg-light-surface-container-lowest px-gutter-md py-gutter-md border-t border-light-outline-variant">
              <div class="font-headline text-headline-sm text-light-primary">Prof. Dr. R. Hartono Wibowo, M.Sc.</div>
              <div class="font-body text-body-sm text-light-on-surface-variant">Direktur Sekolah Pascasarjana</div>
            </figcaption>
          </figure>
        </div>
        <div class="lg:col-span-8 flex flex-col gap-gutter-md">
          <div>
            <span class="font-label text-label-md text-light-secondary uppercase">Sambutan Pimpinan</span>
            <h2 class="font-headline text-headline-lg text-light-primary mt-1">Membangun Tradisi Keilmuan yang Berdampak</h2>
          </div>
          <div class="w-16 h-1 bg-gold-bright rounded-sm" aria-hidden="true"></div>
          <p class="font-body text-body-lg text-light-on-surface text-pretty">
            Selamat datang di Portal Sekolah Pascasarjana Universitas Nusantara. Kami berkomitmen menyelenggarakan pendidikan Magister dan Doktor yang berintegritas, berbasis riset, dan berorientasi pada kontribusi nyata bagi masyarakat.
          </p>
          <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
            Melalui ekosistem akademik yang kolaboratif, dukungan fasilitas riset yang memadai, serta jejaring kemitraan nasional maupun internasional, kami mendorong setiap mahasiswa untuk menghasilkan karya ilmiah yang bermutu dan relevan dengan perkembangan ilmu pengetahuan. Portal ini kami hadirkan sebagai pusat informasi akademik resmi bagi mahasiswa, dosen, calon mahasiswa, dan mitra institusi.
          </p>
          <div class="pt-gutter-sm">
            <a href="{{ route('program-studi-fasilitas') }}" class="inline-flex items-center gap-gutter-sm font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change">
              <span>Kenali Visi &amp; Misi Sekolah Pascasarjana</span>
              <span class="material-symbols-outlined text-body-lg" aria-hidden="true">arrow_forward</span>
            </a>
          </div>
        </div>
      </div>
    </section>
    <!-- 3. Berita Terbaru & Pengumuman Resmi -->
    <section class="bg-light-surface">
      <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-gutter-xl py-section grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
        <!-- Berita Terbaru (8 cols) -->
        <div class="lg:col-span-8 flex flex-col gap-gutter-lg">
          <div class="flex flex-wrap items-end justify-between gap-gutter-md">
            <div>
              <span class="font-label text-label-md text-light-secondary uppercase">Kabar Kampus</span>
              <h2 class="font-headline text-headline-lg text-light-primary">Berita Terbaru</h2>
            </div>
            <a href="{{ route('berita-pengumuman') }}" class="inline-flex items-center gap-gutter-sm font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change">
              <span>Arsip Berita</span>
              <span class="material-symbols-outlined text-body-lg" aria-hidden="true">arrow_forward</span>
            </a>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
            <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col">
              <img src="https://picsum.photos/seed/berita-wisuda/640/360" alt="Prosesi wisuda doktor di aula Universitas Nusantara" class="w-full h-48 object-cover" width="640" height="360">
              <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1 justify-between">
                <div class="flex flex-col gap-gutter-xs">
                  <span class="font-label text-label-md text-light-secondary uppercase" data-design-text-token="label-md">Akademik</span>
                  <h3 class="font-headline text-headline-sm text-light-on-surface" data-design-text-token="headline-sm">Wisuda Pascasarjana Periode IV Kukuhkan 12 Doktor Baru</h3>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">22 Desember 2026</p>
                  <p class="font-body text-body-md text-light-on-surface-variant pt-1" data-design-text-token="body-md">Sekolah Pascasarjana melepas 186 lulusan Magister dan Doktor yang siap berkontribusi di bidang keilmuan dan pembangunan.</p>
                </div>
                <a href="{{ route('berita-pengumuman') }}" class="font-label text-label-lg text-light-primary hover:text-light-secondary pt-2 inline-flex items-center gap-1">
                  <span>Baca Selengkapnya</span>
                  <span class="material-symbols-outlined text-body-lg" aria-hidden="true">arrow_forward</span>
                </a>
              </div>
            </article>

            <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col">
              <img src="https://picsum.photos/seed/berita-riset/640/360" alt="Peneliti pascasarjana berdiskusi di laboratorium riset" class="w-full h-48 object-cover" width="640" height="360">
              <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1 justify-between">
                <div class="flex flex-col gap-gutter-xs">
                  <span class="font-label text-label-md text-light-secondary uppercase" data-design-text-token="label-md">Kerja Sama</span>
                  <h3 class="font-headline text-headline-sm text-light-on-surface" data-design-text-token="headline-sm">Akses Jurnal Internasional Terindeks Diperluas untuk S2 &amp; S3</h3>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">18 Desember 2026</p>
                  <p class="font-body text-body-md text-light-on-surface-variant pt-1" data-design-text-token="body-md">Perpustakaan Pascasarjana menambah 12 pangkalan data ilmiah bereputasi guna mendukung publikasi tesis dan disertasi.</p>
                </div>
                <a href="{{ route('berita-pengumuman') }}" class="font-label text-label-lg text-light-primary hover:text-light-secondary pt-2 inline-flex items-center gap-1">
                  <span>Baca Selengkapnya</span>
                  <span class="material-symbols-outlined text-body-lg" aria-hidden="true">arrow_forward</span>
                </a>
              </div>
            </article>
          </div>
        </div>

        <!-- Pengumuman Resmi (4 cols) -->
        <aside class="lg:col-span-4 flex flex-col gap-gutter-lg">
          <div class="flex items-end justify-between gap-gutter-sm">
            <div>
              <span class="font-label text-label-md text-light-secondary uppercase">Papan Informasi</span>
              <h2 class="font-headline text-headline-lg text-light-primary">Pengumuman</h2>
            </div>
            <a href="{{ route('berita-pengumuman') }}" class="font-label text-label-md text-light-primary hover:text-light-secondary">Lihat Semua</a>
          </div>

          <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md divide-y divide-light-outline-variant shadow-sm">
            <a href="{{ route('berita-pengumuman') }}" class="p-gutter-md flex flex-col gap-gutter-xs hover:bg-light-surface-container-low transition-colors duration-state-change">
              <div class="flex items-center justify-between gap-2">
                <span class="font-mono text-mono-md text-light-secondary tabular-nums">24 Des 2026</span>
                <span class="px-2 py-0.5 rounded-sm bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Penting</span>
              </div>
              <h3 class="font-label text-label-lg text-light-on-surface">Pendaftaran Yudisium Periode Februari 2027 Dibuka</h3>
            </a>
            <a href="{{ route('berita-pengumuman') }}" class="p-gutter-md flex flex-col gap-gutter-xs hover:bg-light-surface-container-low transition-colors duration-state-change">
              <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">20 Des 2026</span>
              <h3 class="font-label text-label-lg text-light-on-surface">Jadwal Heregistrasi &amp; Pengisian KRS Semester Genap</h3>
            </a>
            <a href="{{ route('berita-pengumuman') }}" class="p-gutter-md flex flex-col gap-gutter-xs hover:bg-light-surface-container-low transition-colors duration-state-change">
              <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">15 Des 2026</span>
              <h3 class="font-label text-label-lg text-light-on-surface">Pembukaan Hibah Riset Disertasi &amp; Tesis Tahun Anggaran 2027</h3>
            </a>
            <a href="{{ route('berita-pengumuman') }}" class="p-gutter-md flex flex-col gap-gutter-xs hover:bg-light-surface-container-low transition-colors duration-state-change">
              <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">10 Des 2026</span>
              <h3 class="font-label text-label-lg text-light-on-surface">Pedoman Unggah Mandiri Karya Ilmiah ke E-Repository</h3>
            </a>
          </div>
        </aside>
      </div>
    </section>
    <!-- 4. Program Studi S2 & S3 -->
    <section class="bg-light-surface-container-low border-y border-light-outline-variant">
      <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-gutter-xl py-section flex flex-col gap-gutter-lg">
        <div class="flex flex-wrap items-end justify-between gap-gutter-md">
          <div>
            <span class="font-label text-label-md text-light-secondary uppercase">Pilihan Akademik</span>
            <h2 class="font-headline text-headline-lg text-light-primary">Program Studi S2 &amp; S3</h2>
            <p class="font-body text-body-md text-light-on-surface-variant mt-1 max-w-prose">Program studi terakreditasi dengan kurikulum berbasis riset dan bimbingan promotor berpengalaman.</p>
          </div>
          <a href="{{ route('program-studi-fasilitas') }}" class="inline-flex items-center gap-gutter-sm font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change">
            <span>Lihat Semua Program</span>
            <span class="material-symbols-outlined text-body-lg" aria-hidden="true">arrow_forward</span>
          </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter-lg">
          <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col">
            <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
              <div class="flex items-center justify-between gap-gutter-sm">
                <span class="px-2.5 py-1 rounded-sm bg-light-primary-container text-light-on-primary-container font-label text-label-sm">S2</span>
                <span class="px-2.5 py-1 rounded-sm bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Unggul</span>
              </div>
              <h3 class="font-headline text-headline-sm text-light-on-surface pt-gutter-xs">Magister Manajemen Pendidikan</h3>
              <p class="font-body text-body-sm text-light-on-surface-variant">Fokus pada kepemimpinan lembaga pendidikan, kebijakan, dan inovasi tata kelola akademik.</p>
            </div>
            <div class="px-gutter-lg pb-gutter-lg">
              <a href="{{ route('program-studi-fasilitas') }}" class="font-label text-label-md text-light-primary hover:text-light-secondary inline-flex items-center gap-1">
                <span>Detail Program</span>
                <span class="material-symbols-outlined text-body-md" aria-hidden="true">chevron_right</span>
              </a>
            </div>
          </article>

          <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col">
            <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
              <div class="flex items-center justify-between gap-gutter-sm">
                <span class="px-2.5 py-1 rounded-sm bg-light-primary-container text-light-on-primary-container font-label text-label-sm">S3</span>
                <span class="px-2.5 py-1 rounded-sm bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Unggul</span>
              </div>
              <h3 class="font-headline text-headline-sm text-light-on-surface pt-gutter-xs">Doktor Ilmu Pendidikan</h3>
              <p class="font-body text-body-sm text-light-on-surface-variant">Riset mendalam tentang teori pendidikan, evaluasi program, dan pengembangan kebijakan.</p>
            </div>
            <div class="px-gutter-lg pb-gutter-lg">
              <a href="{{ route('program-studi-fasilitas') }}" class="font-label text-label-md text-light-primary hover:text-light-secondary inline-flex items-center gap-1">
                <span>Detail Program</span>
                <span class="material-symbols-outlined text-body-md" aria-hidden="true">chevron_right</span>
              </a>
            </div>
          </article>

          <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col">
            <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
              <div class="flex items-center justify-between gap-gutter-sm">
                <span class="px-2.5 py-1 rounded-sm bg-light-primary-container text-light-on-primary-container font-label text-label-sm">S2</span>
                <span class="px-2.5 py-1 rounded-sm bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Baik Sekali</span>
              </div>
              <h3 class="font-headline text-headline-sm text-light-on-surface pt-gutter-xs">Magister Teknik Lingkungan</h3>
              <p class="font-body text-body-sm text-light-on-surface-variant">Pengembangan solusi rekayasa berkelanjutan untuk pengelolaan lingkungan dan sumber daya.</p>
            </div>
            <div class="px-gutter-lg pb-gutter-lg">
              <a href="{{ route('program-studi-fasilitas') }}" class="font-label text-label-md text-light-primary hover:text-light-secondary inline-flex items-center gap-1">
                <span>Detail Program</span>
                <span class="material-symbols-outlined text-body-md" aria-hidden="true">chevron_right</span>
              </a>
            </div>
          </article>

          <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col">
            <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
              <div class="flex items-center justify-between gap-gutter-sm">
                <span class="px-2.5 py-1 rounded-sm bg-light-primary-container text-light-on-primary-container font-label text-label-sm">S3</span>
                <span class="px-2.5 py-1 rounded-sm bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Unggul</span>
              </div>
              <h3 class="font-headline text-headline-sm text-light-on-surface pt-gutter-xs">Doktor Studi Pembangunan</h3>
              <p class="font-body text-body-sm text-light-on-surface-variant">Kajian lintas disiplin mengenai pembangunan wilayah, kebijakan publik, dan ekonomi berkelanjutan.</p>
            </div>
            <div class="px-gutter-lg pb-gutter-lg">
              <a href="{{ route('program-studi-fasilitas') }}" class="font-label text-label-md text-light-primary hover:text-light-secondary inline-flex items-center gap-1">
                <span>Detail Program</span>
                <span class="material-symbols-outlined text-body-md" aria-hidden="true">chevron_right</span>
              </a>
            </div>
          </article>
        </div>
      </div>
    </section>
    <!-- 5. Fasilitas Pendukung Riset & Perkuliahan -->
    <section class="bg-light-surface">
      <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-gutter-xl py-section flex flex-col gap-gutter-lg">
        <div class="flex flex-wrap items-end justify-between gap-gutter-md">
          <div>
            <span class="font-label text-label-md text-light-secondary uppercase">Lingkungan Akademik</span>
            <h2 class="font-headline text-headline-lg text-light-primary">Fasilitas Pendukung Riset &amp; Perkuliahan</h2>
          </div>
          <a href="{{ route('program-studi-fasilitas') }}" class="inline-flex items-center gap-gutter-sm font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change">
            <span>Lihat Semua Fasilitas</span>
            <span class="material-symbols-outlined text-body-lg" aria-hidden="true">arrow_forward</span>
          </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg">
          <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col">
            <img src="https://picsum.photos/seed/fasilitas-perpustakaan/640/400" alt="Ruang baca perpustakaan pascasarjana dengan koleksi jurnal" class="w-full h-48 object-cover" width="640" height="400">
            <div class="p-gutter-lg flex flex-col gap-gutter-xs flex-1">
              <h3 class="font-headline text-headline-sm text-light-on-surface">Perpustakaan &amp; Ruang Baca</h3>
              <p class="font-body text-body-md text-light-on-surface-variant">Koleksi tesis, disertasi, dan jurnal internasional dengan ruang baca tenang untuk mahasiswa S2/S3.</p>
            </div>
          </article>

          <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col">
            <img src="https://picsum.photos/seed/fasilitas-lab/640/400" alt="Laboratorium riset pascasarjana dengan peralatan modern" class="w-full h-48 object-cover" width="640" height="400">
            <div class="p-gutter-lg flex flex-col gap-gutter-xs flex-1">
              <h3 class="font-headline text-headline-sm text-light-on-surface">Laboratorium Riset Terpadu</h3>
              <p class="font-body text-body-md text-light-on-surface-variant">Fasilitas laboratorium lintas bidang untuk mendukung eksperimen, analisis data, dan publikasi ilmiah.</p>
            </div>
          </article>

          <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col">
            <img src="https://picsum.photos/seed/fasilitas-aula/640/400" alt="Ruang sidang terbuka pascasarjana" class="w-full h-48 object-cover" width="640" height="400">
            <div class="p-gutter-lg flex flex-col gap-gutter-xs flex-1">
              <h3 class="font-headline text-headline-sm text-light-on-surface">Auditorium &amp; Ruang Sidang</h3>
              <p class="font-body text-body-md text-light-on-surface-variant">Ruang ujian terbuka promosi doktor berkapasitas 180 kursi dengan sistem konferensi hibrida.</p>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- 6. Sorotan Jadwal Seminar -->
    <section class="bg-light-surface-container-low border-t border-light-outline-variant">
      <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-gutter-xl py-section flex flex-col gap-gutter-lg">
        <div class="flex flex-wrap items-end justify-between gap-gutter-md">
          <div>
            <span class="font-label text-label-md text-light-secondary uppercase">Agenda Akademik Terdekat</span>
            <h2 class="font-headline text-headline-lg text-light-primary">Sorotan Jadwal Seminar &amp; Ujian</h2>
          </div>
          <a href="{{ route('jadwal-seminar') }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded bg-light-primary-container text-light-on-primary font-label text-label-lg hover:bg-light-primary transition-colors duration-state-change">
            <span>Buka Modul Jadwal Seminar</span>
          </a>
        </div>

        <div data-component-id="table-standard" data-component-type="table" data-component-variant="standard" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-x-auto shadow-sm">
          <table class="w-full text-left border-collapse min-w-[700px]">
            <thead class="bg-light-primary-container text-light-on-primary">
              <tr>
                <th scope="col" class="px-gutter-md py-3.5 font-label text-label-md">
                  <span data-design-text-token="label-md">Tanggal &amp; Waktu</span>
                </th>
                <th scope="col" class="px-gutter-md py-3.5 font-label text-label-md">
                  <span data-design-text-token="label-md">Jenis Seminar</span>
                </th>
                <th scope="col" class="px-gutter-md py-3.5 font-label text-label-md">
                  <span data-design-text-token="label-md">Mahasiswa &amp; Judul Penelitian</span>
                </th>
                <th scope="col" class="px-gutter-md py-3.5 font-label text-label-md">
                  <span data-design-text-token="label-md">Ruangan</span>
                </th>
              </tr>
            </thead>
            <tbody class="divide-y divide-light-outline-variant">
              <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change">
                <td class="px-gutter-md py-4 font-mono text-mono-md text-light-on-surface tabular-nums">
                  <span data-design-text-token="mono-md">24 Des 2026 — 09.00 WIB</span>
                </td>
                <td class="px-gutter-md py-4">
                  <span class="px-2.5 py-1 rounded-sm bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Promosi Doktor (S3)</span>
                </td>
                <td class="px-gutter-md py-4">
                  <div class="font-label text-label-lg text-light-on-surface">Raka Pratama, M.Si.</div>
                  <div class="font-body text-body-sm text-light-on-surface-variant">Model Ketahanan Ekosistem Pesisir Berbasis Tata Kelola Kolaboratif</div>
                </td>
                <td class="px-gutter-md py-4 font-body text-body-md text-light-on-surface-variant">
                  <span data-design-text-token="body-md">Auditorium Lt. 3</span>
                </td>
              </tr>
              <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change">
                <td class="px-gutter-md py-4 font-mono text-mono-md text-light-on-surface tabular-nums">
                  <span data-design-text-token="mono-md">26 Des 2026 — 13.00 WIB</span>
                </td>
                <td class="px-gutter-md py-4">
                  <span class="px-2.5 py-1 rounded-sm bg-light-primary-container text-light-on-primary-container font-label text-label-sm">Seminar Hasil (S2)</span>
                </td>
                <td class="px-gutter-md py-4">
                  <div class="font-label text-label-lg text-light-on-surface">Siti Rahmawati, S.Pd.</div>
                  <div class="font-body text-body-sm text-light-on-surface-variant">Evaluasi Transformasi Digital Manajemen Sekolah Menengah</div>
                </td>
                <td class="px-gutter-md py-4 font-body text-body-md text-light-on-surface-variant">
                  <span data-design-text-token="body-md">Ruang Sidang 204</span>
                </td>
              </tr>
              <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change">
                <td class="px-gutter-md py-4 font-mono text-mono-md text-light-on-surface tabular-nums">
                  <span data-design-text-token="mono-md">29 Des 2026 — 10.00 WIB</span>
                </td>
                <td class="px-gutter-md py-4">
                  <span class="px-2.5 py-1 rounded-sm bg-success-container text-on-success-container font-label text-label-sm">Seminar Proposal (S3)</span>
                </td>
                <td class="px-gutter-md py-4">
                  <div class="font-label text-label-lg text-light-on-surface">Drs. Agus Setiawan, M.M.</div>
                  <div class="font-body text-body-sm text-light-on-surface-variant">Dinamika Ekonomi Sirkular pada Kawasan Industri Menengah</div>
                </td>
                <td class="px-gutter-md py-4 font-body text-body-md text-light-on-surface-variant">
                  <span data-design-text-token="body-md">Ruang Sidang 102</span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </section>
  </main>
@endsection
