<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin Portal — Sekolah Pascasarjana Universitas Nusantara</title>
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
</head>
<body class="bg-light-surface text-light-on-surface font-body min-h-screen flex flex-col">
<header class="bg-light-primary-container text-light-on-primary border-b-2 border-gold">
    <div class="max-w-[1280px] mx-auto px-gutter-md lg:px-gutter-xl py-3.5 flex items-center justify-between">
      <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm">
        <div class="w-9 h-9 rounded bg-gold-bright text-light-on-secondary-container flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">account_balance</span>
        </div>
        <div class="flex flex-col">
          <span class="font-headline text-headline-sm text-light-on-primary leading-tight">Sekolah Pascasarjana</span>
          <span class="font-body text-body-sm text-light-on-primary-container">Portal Administrasi Terpadu</span>
        </div>
      </a>
      <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 font-label text-label-md text-gold-bright hover:underline">
        <span class="material-symbols-outlined text-body-lg" aria-hidden="true">arrow_back</span>
        <span>Kembali ke Portal Publik</span>
      </a>
    </div>
  </header>
<main class="flex-1 flex items-center justify-center px-gutter-md py-section">
    <div class="w-full max-w-md bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-md overflow-hidden">
      <div class="h-1.5 bg-gold-bright w-full"></div>
      <div class="p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg">
        <div class="flex flex-col gap-gutter-xs text-center">
          <div class="w-12 h-12 rounded-full bg-light-primary-container text-gold-bright flex items-center justify-center mx-auto mb-1">
            <span class="material-symbols-outlined text-headline-lg" aria-hidden="true">lock</span>
          </div>
          <h1 class="font-headline text-headline-lg text-light-primary">Login Pengelola</h1>
          <p class="font-body text-body-md text-light-on-surface-variant">
            Gunakan akun staf pengelola resmi Sekolah Pascasarjana Universitas Nusantara.
          </p>
        </div>

        <form action="{{ route('login') }}" method="POST" class="flex flex-col gap-gutter-md">
            @csrf
            @if ($errors->any())
              <div role="alert" class="rounded border border-light-error bg-light-error-container px-gutter-md py-gutter-sm font-body text-body-sm text-light-on-error-container">
                @foreach ($errors->all() as $error)
                  <p>{{ $error }}</p>
                @endforeach
              </div>
            @endif
          <!-- COMPONENT: input-field-icon -->
          <label data-component-id="input-field-icon" data-component-type="input-field" data-component-variant="with-icon" class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-light-on-surface" data-design-text-token="label-md">Email Institusi</span>
            <div class="relative flex items-center">
              <span class="material-symbols-outlined absolute left-3 text-light-on-surface-variant text-headline-sm pointer-events-none" aria-hidden="true">mail</span>
              <input id="admin-email" name="email" type="email" value="{{ old('email') }}" required inputmode="email" autocomplete="username" class="w-full pl-10 pr-gutter-md py-2.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary">
            </div>
          </label>

          <!-- Password Field -->
          <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-light-on-surface">Kata Sandi</span>
            <div class="relative flex items-center">
              <span class="material-symbols-outlined absolute left-3 text-light-on-surface-variant text-headline-sm pointer-events-none" aria-hidden="true">key</span>
              <input id="admin-password" name="password" type="password" required autocomplete="current-password" class="w-full pl-10 pr-12 py-2.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary">
              <button id="toggle-pw" type="button" aria-label="Tampilkan kata sandi" class="absolute right-2 p-1.5 rounded text-light-on-surface-variant hover:text-light-primary cursor-pointer">
                <span id="pw-icon" class="material-symbols-outlined text-headline-sm" aria-hidden="true">visibility</span>
              </button>
            </div>
          </label>

          <div class="flex items-center justify-between gap-gutter-sm">
            <label class="inline-flex items-center gap-2 cursor-pointer">
              <input type="checkbox" name="remember" value="1" checked class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
              <span class="font-body text-body-sm text-light-on-surface-variant">Ingat sesi perangkat ini</span>
            </label>
            <span class="font-body text-body-sm text-light-on-surface-variant">hubungi pengelola sistem</span>
          </div>

          <!-- COMPONENT: button-primary -->
          <button data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="submit" class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-light-primary-container text-light-on-primary font-label text-label-lg hover:bg-light-primary transition-colors duration-state-change cursor-pointer mt-gutter-xs">
            <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">login</span>
            <span data-design-text-token="label-lg">Masuk ke Dashboard</span>
          </button>
        </form>

        <div class="pt-gutter-md border-t border-light-outline-variant text-center font-body text-body-sm text-light-on-surface-variant">
          Kendala akses akun? Hubungi Pusat Data &amp; Sistem Informasi (ext. 402).
        </div>
      </div>
    </div>
  </main>
<footer class="py-4 px-gutter-md text-center font-body text-body-sm text-light-on-surface-variant">
    &copy; 2026 Sekolah Pascasarjana Universitas Nusantara. Sistem Autentikasi Internal.
  </footer>
  <script>
    (function () {
      var toggle = document.getElementById('toggle-pw');
      var pw = document.getElementById('admin-password');
      var icon = document.getElementById('pw-icon');
      if (toggle && pw && icon) {
        toggle.addEventListener('click', function () {
          if (pw.type === 'password') {
            pw.type = 'text';
            icon.textContent = 'visibility_off';
          } else {
            pw.type = 'password';
            icon.textContent = 'visibility';
          }
        });
      }
    })();
  </script>
</body>
</html>
