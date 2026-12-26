<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Dashboard Pengelola — Sekolah Pascasarjana Universitas Nusantara')</title>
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
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  @stack('head')
</head>
<body class="bg-light-surface text-light-on-surface font-body min-h-screen flex flex-col lg:flex-row" x-data="{ sidebarOpen: false }">
  <!-- Mobile Admin Topbar (360px) -->
  <div class="lg:hidden bg-light-primary-container text-light-on-primary border-b-2 border-gold px-gutter-md py-3 flex items-center justify-between">
    <div class="flex items-center gap-gutter-sm">
      <div class="w-8 h-8 rounded bg-gold-bright text-light-on-secondary-container flex items-center justify-center">
        <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">account_balance</span>
      </div>
      <span class="font-headline text-headline-sm">@yield('mobile-title', 'Panel Pengelola')</span>
    </div>
    <button type="button" aria-label="Buka sidebar admin" aria-controls="admin-sidebar" :aria-expanded="sidebarOpen.toString()" @click="sidebarOpen = !sidebarOpen" class="p-2 rounded bg-light-primary text-light-on-primary">
      <span class="material-symbols-outlined text-headline-md" aria-hidden="true">menu</span>
    </button>
  </div>

  <!-- Sidebar Admin -->
  <aside id="admin-sidebar" @keydown.escape.window="sidebarOpen = false" class="w-full lg:w-[260px] shrink-0 bg-light-primary-container text-light-on-primary flex-col justify-between border-r border-light-outline lg:min-h-screen" :class="sidebarOpen ? 'flex' : 'hidden lg:flex'">
    <div class="flex flex-col">
      <div class="p-gutter-lg border-b border-light-outline flex items-center gap-gutter-sm">
        <div class="w-10 h-10 rounded bg-gold-bright text-light-on-secondary-container flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-headline-md" aria-hidden="true">account_balance</span>
        </div>
        <div class="flex flex-col">
          <span class="font-headline text-headline-sm text-light-on-primary leading-tight">Panel Pengelola</span>
          <span class="font-body text-body-sm text-light-on-primary-container">Sekolah Pascasarjana</span>
        </div>
      </div>

      <nav aria-label="Menu Admin" class="p-gutter-md flex flex-col gap-gutter-xs font-label text-label-md">
        <a href="{{ route('admin.dashboard') }}" @if(request()->routeIs('admin.dashboard')) aria-current="page" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded bg-light-primary text-gold-bright border-l-4 border-gold-bright" @else class="flex items-center gap-gutter-sm px-3 py-2.5 rounded text-light-on-primary hover:bg-light-primary transition-colors" @endif>
          <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">dashboard</span>
          <span>Dashboard</span>
        </a>
        <div class="pt-gutter-sm pb-1 px-3 font-label text-label-sm text-light-on-primary-container uppercase">Kelola Konten &amp; Data</div>
        <a href="{{ route('admin.kelola-data', ['modul' => 'berita']) }}" @if(request()->routeIs('admin.kelola-data') && request()->query('modul', 'berita') === 'berita') aria-current="page" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded bg-light-primary text-gold-bright border-l-4 border-gold-bright" @else class="flex items-center gap-gutter-sm px-3 py-2.5 rounded text-light-on-primary hover:bg-light-primary transition-colors" @endif @click="sidebarOpen = false">
          <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">newspaper</span>
          <span>Kelola Berita</span>
        </a>
        <a href="{{ route('admin.kelola-data', ['modul' => 'pengumuman']) }}" @if(request()->routeIs('admin.kelola-data') && request()->query('modul') === 'pengumuman') aria-current="page" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded bg-light-primary text-gold-bright border-l-4 border-gold-bright" @else class="flex items-center gap-gutter-sm px-3 py-2.5 rounded text-light-on-primary hover:bg-light-primary transition-colors" @endif @click="sidebarOpen = false">
          <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">campaign</span>
          <span>Kelola Pengumuman</span>
        </a>
        <a href="{{ route('admin.kelola-data', ['modul' => 'seminar']) }}" @if(request()->routeIs('admin.kelola-data') && request()->query('modul') === 'seminar') aria-current="page" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded bg-light-primary text-gold-bright border-l-4 border-gold-bright" @else class="flex items-center gap-gutter-sm px-3 py-2.5 rounded text-light-on-primary hover:bg-light-primary transition-colors" @endif @click="sidebarOpen = false">
          <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">event_note</span>
          <span>Kelola Jadwal Seminar</span>
        </a>
        @if (auth()->user()?->isAdmin())
        <a href="{{ route('admin.kelola-data', ['modul' => 'prodi']) }}" @if(request()->routeIs('admin.kelola-data') && request()->query('modul') === 'prodi') aria-current="page" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded bg-light-primary text-gold-bright border-l-4 border-gold-bright" @else class="flex items-center gap-gutter-sm px-3 py-2.5 rounded text-light-on-primary hover:bg-light-primary transition-colors" @endif @click="sidebarOpen = false">
          <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">school</span>
          <span>Kelola Program Studi</span>
        </a>
        <a href="{{ route('admin.kelola-data', ['modul' => 'fasilitas']) }}" @if(request()->routeIs('admin.kelola-data') && request()->query('modul') === 'fasilitas') aria-current="page" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded bg-light-primary text-gold-bright border-l-4 border-gold-bright" @else class="flex items-center gap-gutter-sm px-3 py-2.5 rounded text-light-on-primary hover:bg-light-primary transition-colors" @endif @click="sidebarOpen = false">
          <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">apartment</span>
          <span>Kelola Fasilitas</span>
        </a>
        <a href="{{ route('admin.kelola-data', ['modul' => 'pengguna']) }}" @if(request()->routeIs('admin.kelola-data') && request()->query('modul') === 'pengguna') aria-current="page" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded bg-light-primary text-gold-bright border-l-4 border-gold-bright" @else class="flex items-center gap-gutter-sm px-3 py-2.5 rounded text-light-on-primary hover:bg-light-primary transition-colors" @endif @click="sidebarOpen = false">
          <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">group</span>
          <span>Kelola Pengguna</span>
        </a>
        @endif
      </nav>
    </div>

    <div class="p-gutter-md border-t border-light-outline flex flex-col gap-gutter-xs">
      <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm px-3 py-2 rounded text-light-on-primary-container hover:text-gold-bright font-label text-label-md">
        <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">public</span>
        <span>Lihat Portal Publik</span>
      </a>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="w-full flex items-center gap-gutter-sm px-3 py-2 rounded text-gold-bright hover:bg-light-primary font-label text-label-md text-left cursor-pointer">
          <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">logout</span>
          <span>Keluar Sesi</span>
        </button>
      </form>
    </div>
  </aside>

  <!-- Main Workspace -->
  <div class="flex-1 flex flex-col min-w-0">
    @yield('content')
  </div>

  @stack('scripts')
</body>
</html>
