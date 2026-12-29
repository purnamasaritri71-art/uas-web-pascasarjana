<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Sekolah Pascasarjana Universitas Nusantara')</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">/** @type {import('tailwindcss').Config} */
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'navy': '#0F2A4D',
        'gold': '#D4A017',
        'gold-bright': '#FFC641',
        'success': '#166534',
        'on-success': '#FFFFFF',
        'success-container': '#DCFCE7',
        'on-success-container': '#14532D',
        'warning': '#B45309',
        'on-warning': '#FFFFFF',
        'warning-container': '#FEF3C7',
        'on-warning-container': '#78350F',
        'light-primary': '#001531',
        'light-on-primary': '#FFFFFF',
        'light-primary-container': '#0F2A4D',
        'light-on-primary-container': '#D5E3FF',
        'light-secondary': '#795900',
        'light-on-secondary': '#FFFFFF',
        'light-secondary-container': '#FFC641',
        'light-on-secondary-container': '#261A00',
        'light-tertiary': '#251000',
        'light-on-tertiary': '#FFFFFF',
        'light-tertiary-container': '#432100',
        'light-on-tertiary-container': '#FFDCC2',
        'light-error': '#BA1A1A',
        'light-on-error': '#FFFFFF',
        'light-error-container': '#FFDAD6',
        'light-on-error-container': '#93000A',
        'light-background': '#FAF9FC',
        'light-on-background': '#1A1B1E',
        'light-surface': '#FAF9FC',
        'light-surface-dim': '#DBD9DD',
        'light-surface-bright': '#FAF9FC',
        'light-surface-container-lowest': '#FFFFFF',
        'light-surface-container-low': '#F4F3F6',
        'light-surface-container': '#EFEDF1',
        'light-surface-container-high': '#E9E7EB',
        'light-surface-container-highest': '#E3E2E5',
        'light-on-surface': '#1A1B1E',
        'light-surface-variant': '#E0E2EB',
        'light-on-surface-variant': '#44474E',
        'light-outline': '#74777F',
        'light-outline-variant': '#C4C6CF',
        'light-inverse-surface': '#2F3033',
        'light-inverse-on-surface': '#F2F0F4',
        'light-inverse-primary': '#B0C7F3',
      },
      borderRadius: {
        'sm': '4px',
        'DEFAULT': '8px',
        'md': '12px',
        'lg': '16px',
        'xl': '24px',
        'full': '9999px',
      },
      spacing: {
        'gutter-xs': '4px',
        'gutter-sm': '8px',
        'gutter-md': '16px',
        'gutter-lg': '24px',
        'gutter-xl': '32px',
        'section': '48px',
        'section-lg': '64px',
        'page-margin': '24px',
      },
      fontFamily: {
        'display': ['"Gelasio"', 'serif'],
        'headline': ['"Gelasio"', 'serif'],
        'body': ['"Lato"', 'sans-serif'],
        'label': ['"Lato"', 'sans-serif'],
        'mono': ['"Spline Sans Mono"', 'monospace'],
      },
      fontSize: {
        'display-lg': ['44px', { lineHeight: '52px', letterSpacing: '-0.5px', fontWeight: '700' }],
        'display-lg-mobile': ['30px', { lineHeight: '38px', letterSpacing: '-0.25px', fontWeight: '700' }],
        'display-md': ['36px', { lineHeight: '44px', letterSpacing: '-0.25px', fontWeight: '700' }],
        'display-md-mobile': ['26px', { lineHeight: '34px', letterSpacing: '0px', fontWeight: '700' }],
        'headline-lg': ['28px', { lineHeight: '36px', letterSpacing: '0px', fontWeight: '700' }],
        'headline-md': ['22px', { lineHeight: '30px', letterSpacing: '0px', fontWeight: '600' }],
        'headline-sm': ['18px', { lineHeight: '26px', letterSpacing: '0px', fontWeight: '700' }],
        'body-lg': ['16px', { lineHeight: '26px', letterSpacing: '0px', fontWeight: '400' }],
        'body-md': ['14px', { lineHeight: '22px', letterSpacing: '0.1px', fontWeight: '400' }],
        'body-sm': ['12px', { lineHeight: '18px', letterSpacing: '0.2px', fontWeight: '400' }],
        'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0.1px', fontWeight: '700' }],
        'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.25px', fontWeight: '700' }],
        'label-sm': ['12px', { lineHeight: '14px', letterSpacing: '0.3px', fontWeight: '700' }],
        'mono-md': ['13px', { lineHeight: '18px', letterSpacing: '0px', fontWeight: '500' }],
      },
      transitionDuration: {
        'state-change': '120ms',
        'surface-enter': '220ms',
        'surface-exit': '150ms',
      },
      transitionTimingFunction: {
        'state-change': 'ease-out',
        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
        'surface-exit': 'cubic-bezier(0.3, 0, 1, 1)',
      },
    },
  },
};
</script>
  <link href="https://fonts.googleapis.com/css2?family=Gelasio:wght@600;700&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Spline+Sans+Mono:wght@500&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }
    [hidden] { display: none !important; }
  </style>
  @stack('head')
</head>
<body class="bg-light-surface text-light-on-surface font-body min-h-screen flex flex-col">
  <div class="sticky top-0 z-40 shadow-sm">
  <!-- Top Utility Bar -->
  <div class="bg-light-primary text-light-on-primary-container border-b border-light-primary-container">
    <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-gutter-xl py-2 flex flex-wrap items-center justify-between gap-gutter-sm">
      <div class="flex flex-wrap items-center gap-gutter-md font-body text-body-sm">
        <span class="inline-flex items-center gap-1.5">
          <span class="material-symbols-outlined text-body-md text-gold-bright" aria-hidden="true">mail</span>
          <span>sps@universitas-nusantara.ac.id</span>
        </span>
        <span class="hidden sm:inline-flex items-center gap-1.5 tabular-nums">
          <span class="material-symbols-outlined text-body-md text-gold-bright" aria-hidden="true">call</span>
          <span>(0274) 551-820</span>
        </span>
      </div>
      <div class="flex items-center gap-gutter-md font-label text-label-md">
        <a href="#sistem-informasi" class="hover:text-gold-bright transition-colors duration-state-change">Sistem Informasi</a>
        <a href="{{ Route::has('login') ? route('login') : url('/login') }}" class="inline-flex items-center gap-1 text-gold-bright hover:underline">
          <span class="material-symbols-outlined text-body-md" aria-hidden="true">admin_panel_settings</span>
          <span>Portal Pengelola</span>
        </a>
      </div>
    </div>
  </div>

  <!-- Main Navbar -->
  <header class="bg-light-primary-container text-light-on-primary border-b-2 border-gold">
    <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-gutter-xl py-3.5 flex items-center justify-between gap-gutter-md">
      <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm">
        <div class="w-10 h-10 rounded bg-gold-bright text-light-on-secondary-container flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-headline-md" aria-hidden="true">account_balance</span>
        </div>
        <div class="flex flex-col">
          <span class="font-headline text-headline-sm text-light-on-primary leading-tight">Sekolah Pascasarjana</span>
          <span class="font-body text-body-sm text-light-on-primary-container">Universitas Nusantara</span>
        </div>
      </a>

      <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-gutter-lg font-label text-label-lg">
        <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" class="text-gold-bright border-b-2 border-gold-bright pb-1" @else class="text-light-on-primary hover:text-gold-bright transition-colors duration-state-change pb-1" @endif>Beranda</a>
        <a href="{{ route('berita-pengumuman') }}" @if(request()->routeIs('berita-pengumuman')) aria-current="page" class="text-gold-bright border-b-2 border-gold-bright pb-1" @else class="text-light-on-primary hover:text-gold-bright transition-colors duration-state-change pb-1" @endif>Berita &amp; Pengumuman</a>
        <a href="{{ route('program-studi-fasilitas') }}" @if(request()->routeIs('program-studi-fasilitas')) aria-current="page" class="text-gold-bright border-b-2 border-gold-bright pb-1" @else class="text-light-on-primary hover:text-gold-bright transition-colors duration-state-change pb-1" @endif>Program Studi &amp; Fasilitas</a>
        <a href="{{ route('jadwal-seminar') }}" @if(request()->routeIs('jadwal-seminar')) aria-current="page" class="text-gold-bright border-b-2 border-gold-bright pb-1" @else class="text-light-on-primary hover:text-gold-bright transition-colors duration-state-change pb-1" @endif>Jadwal Seminar</a>
      </nav>

      <div class="flex items-center gap-gutter-sm">
        <a href="{{ route('jadwal-seminar') }}" class="hidden sm:inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2 rounded bg-gold-bright text-light-on-secondary-container font-label text-label-md hover:bg-gold transition-colors duration-state-change">
          <span>Agenda Seminar</span>
        </a>
        <button id="mobile-menu-btn" type="button" aria-label="Buka menu navigasi" aria-expanded="false" class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded bg-light-primary text-light-on-primary hover:bg-navy">
          <span class="material-symbols-outlined text-headline-md" aria-hidden="true">menu</span>
        </button>
      </div>
    </div>

    <nav id="mobile-menu" hidden aria-label="Navigasi Seluler" class="lg:hidden bg-light-primary border-t border-light-outline px-gutter-md py-gutter-md flex flex-col gap-gutter-sm font-label text-label-lg">
      <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" class="py-2 px-3 rounded bg-light-primary-container text-gold-bright" @else class="py-2 px-3 rounded text-light-on-primary hover:bg-light-primary-container" @endif>Beranda</a>
      <a href="{{ route('berita-pengumuman') }}" @if(request()->routeIs('berita-pengumuman')) aria-current="page" class="py-2 px-3 rounded bg-light-primary-container text-gold-bright" @else class="py-2 px-3 rounded text-light-on-primary hover:bg-light-primary-container" @endif>Berita &amp; Pengumuman</a>
      <a href="{{ route('program-studi-fasilitas') }}" @if(request()->routeIs('program-studi-fasilitas')) aria-current="page" class="py-2 px-3 rounded bg-light-primary-container text-gold-bright" @else class="py-2 px-3 rounded text-light-on-primary hover:bg-light-primary-container" @endif>Program Studi &amp; Fasilitas</a>
      <a href="{{ route('jadwal-seminar') }}" @if(request()->routeIs('jadwal-seminar')) aria-current="page" class="py-2 px-3 rounded bg-light-primary-container text-gold-bright" @else class="py-2 px-3 rounded text-light-on-primary hover:bg-light-primary-container" @endif>Jadwal Seminar</a>
      <a href="{{ Route::has('login') ? route('login') : url('/login') }}" class="py-2 px-3 rounded text-gold-bright hover:bg-light-primary-container">Portal Pengelola</a>
    </nav>
  </header>
  </div>

  @yield('content')
  <!-- Footer Tautan Sistem Informasi -->
  <footer id="sistem-informasi" class="bg-light-primary text-light-on-primary border-t-4 border-gold">
    <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-gutter-xl py-section grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter-xl">
      <div class="flex flex-col gap-gutter-sm">
        <div class="flex items-center gap-gutter-sm">
          <div class="w-9 h-9 rounded bg-gold-bright text-light-on-secondary-container flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">account_balance</span>
          </div>
          <span class="font-headline text-headline-sm text-light-on-primary">Sekolah Pascasarjana</span>
        </div>
        <p class="font-body text-body-sm text-light-on-primary-container text-pretty">
          Gedung Pascasarjana Universitas Nusantara, Jl. Teknika Utara No. 14, Yogyakarta 55281.
        </p>
      </div>

      <div class="flex flex-col gap-gutter-sm">
        <h3 class="font-label text-label-lg text-gold-bright">Tautan Sistem Informasi</h3>
        <ul class="flex flex-col gap-gutter-xs font-body text-body-sm text-light-on-primary-container">
          <li><a href="https://siakad.universitas-nusantara.ac.id" target="_blank" rel="noopener noreferrer" class="hover:text-gold-bright transition-colors">SIAKAD Pascasarjana</a></li>
          <li><a href="https://pmb.universitas-nusantara.ac.id" target="_blank" rel="noopener noreferrer" class="hover:text-gold-bright transition-colors">Admisi &amp; PMB Daring</a></li>
          <li><a href="https://repository.universitas-nusantara.ac.id" target="_blank" rel="noopener noreferrer" class="hover:text-gold-bright transition-colors">E-Repository Tesis &amp; Disertasi</a></li>
          <li><a href="https://jurnal.universitas-nusantara.ac.id" target="_blank" rel="noopener noreferrer" class="hover:text-gold-bright transition-colors">Portal Jurnal Ilmiah</a></li>
          <li><a href="https://elearning.universitas-nusantara.ac.id" target="_blank" rel="noopener noreferrer" class="hover:text-gold-bright transition-colors">E-Learning Magister &amp; Doktor</a></li>
        </ul>
      </div>

      <div class="flex flex-col gap-gutter-sm">
        <h3 class="font-label text-label-lg text-gold-bright">Navigasi Portal</h3>
        <ul class="flex flex-col gap-gutter-xs font-body text-body-sm text-light-on-primary-container">
          <li><a href="{{ route('home') }}" class="hover:text-gold-bright transition-colors">Beranda</a></li>
          <li><a href="{{ route('berita-pengumuman') }}" class="hover:text-gold-bright transition-colors">Berita &amp; Pengumuman</a></li>
          <li><a href="{{ route('program-studi-fasilitas') }}" class="hover:text-gold-bright transition-colors">Program Studi &amp; Fasilitas</a></li>
          <li><a href="{{ route('jadwal-seminar') }}" class="hover:text-gold-bright transition-colors">Jadwal Seminar</a></li>
          <li><a href="{{ Route::has('login') ? route('login') : url('/login') }}" class="hover:text-gold-bright transition-colors">Login Pengelola</a></li>
        </ul>
      </div>

      <div class="flex flex-col gap-gutter-sm">
        <h3 class="font-label text-label-lg text-gold-bright">Jam Layanan Akademik</h3>
        <p class="font-body text-body-sm text-light-on-primary-container tabular-nums">Senin — Jumat: 08.00 — 16.00 WIB</p>
        <p class="font-body text-body-sm text-light-on-primary-container">Surel: sps@universitas-nusantara.ac.id</p>
        <p class="font-body text-body-sm text-light-on-primary-container tabular-nums">Telepon: (0274) 551-820</p>
      </div>
    </div>
    <div class="bg-light-primary-container border-t border-light-outline py-3 px-gutter-md lg:px-gutter-xl text-center font-body text-body-sm text-light-on-primary-container">
      &copy; 2026 Sekolah Pascasarjana Universitas Nusantara. Hak Cipta Dilindungi.
    </div>
  </footer>

  <script>
    (function () {
      var btn = document.getElementById('mobile-menu-btn');
      var menu = document.getElementById('mobile-menu');
      if (btn && menu) {
        btn.addEventListener('click', function () {
          var isHidden = menu.hasAttribute('hidden');
          if (isHidden) {
            menu.removeAttribute('hidden');
            btn.setAttribute('aria-expanded', 'true');
          } else {
            menu.setAttribute('hidden', '');
            btn.setAttribute('aria-expanded', 'false');
          }
        });
      }
    })();
  </script>
  @stack('scripts')
</body>
</html>
