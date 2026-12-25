---
name: "Portal Pascasarjana — Aksara Akademika"
description: "Sistem desain resmi, akademik, modern, dan bersih untuk Portal Sekolah Pascasarjana dengan warna utama biru tua dan aksen kuning emas."
source: "Stitch project 8557868782896255441 (portal-pascasarjana)"
---

# DESIGN.md — Portal Pascasarjana (Aksara Akademika)

## Overview

Sistem desain **Aksara Akademika** dirancang untuk Portal Web Sekolah Pascasarjana. Gaya visualnya memadukan wibawa institusi pendidikan tinggi dengan keterbacaan modern yang bersih: tipografi serif transisional untuk judul yang berwibawa dipadukan dengan sans-serif humanis yang jernih untuk teks panjang, tabel data, dan formulir administrasi. Tata letak mengutamakan ruang bernapas yang lega, hierarki informasi yang tegas, serta adaptasi mulus antara layar ponsel (360 px) dan desktop (1366 px).

Pendekatan gaya: **Corporate / Modern** dengan nuansa **Editorial Akademik** (mode terang sebagai standar utama).

## Berkas HTML Hasil Ekspor

| Berkas | Halaman Stitch | Ukuran |
| --- | --- | --- |
| `beranda.html` | Beranda — Sekolah Pascasarjana | 1280 × 3392 |
| `berita-pengumuman.html` | Berita & Pengumuman | 1280 × 1511 |
| `program-studi-fasilitas.html` | Program Studi & Fasilitas | 1280 × 1828 |
| `jadwal-detail-seminar.html` | Jadwal & Detail Seminar | 1280 × 1335 |
| `login-admin.html` | Login Admin Portal | 1280 × 1024 |
| `dashboard-admin.html` | Dashboard Admin | 1280 × 1024 |
| `kelola-data-admin.html` | Kelola Data Portal | 1280 × 1024 |

Setiap berkas memuat konfigurasi Tailwind (`#tailwind-config`), tautan Google Fonts, dan Material Symbols Outlined yang sama.

## Colors

Palet warna berakar pada **Biru Tua Akademik** (`#0F2A4D`) sebagai identitas institusi yang tepercaya dan berwibawa, dipadukan dengan **Kuning Emas** (`#D4A017` / `#FFC641`) sebagai aksen kehormatan untuk penanda status penting, tombol aksi utama sekunder, dan garis aksen terpilih.

- **Primary & Primary Container:** Biru tua pekat untuk bilah navigasi, tajuk utama, tombol aksi primer, dan penanda fokus.
- **Secondary & Gold Accent:** Kuning emas untuk lencana akreditasi, sorotan jadwal seminar, dan penanda aktif.
- **Surface Tiers:** Permukaan netral terang bertingkat (`#FAF9FC`, `#FFFFFF`, `#F4F3F6`, `#EFEDF1`) untuk memisahkan kartu, tabel, dan sidebar tanpa bergantung pada garis tepi yang berat.

```yaml
colors:
  navy: "#0F2A4D"
  gold: "#D4A017"
  gold-bright: "#FFC641"
  success: "#166534"
  on-success: "#FFFFFF"
  success-container: "#DCFCE7"
  on-success-container: "#14532D"
  warning: "#B45309"
  on-warning: "#FFFFFF"
  warning-container: "#FEF3C7"
  on-warning-container: "#78350F"
  light:
    primary: "#001531"
    on-primary: "#FFFFFF"
    primary-container: "#0F2A4D"
    on-primary-container: "#D5E3FF"
    secondary: "#795900"
    on-secondary: "#FFFFFF"
    secondary-container: "#FFC641"
    on-secondary-container: "#261A00"
    tertiary: "#251000"
    on-tertiary: "#FFFFFF"
    tertiary-container: "#432100"
    on-tertiary-container: "#FFDCC2"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FFDAD6"
    on-error-container: "#93000A"
    background: "#FAF9FC"
    on-background: "#1A1B1E"
    surface: "#FAF9FC"
    surface-dim: "#DBD9DD"
    surface-bright: "#FAF9FC"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F4F3F6"
    surface-container: "#EFEDF1"
    surface-container-high: "#E9E7EB"
    surface-container-highest: "#E3E2E5"
    on-surface: "#1A1B1E"
    surface-variant: "#E0E2EB"
    on-surface-variant: "#44474E"
    outline: "#74777F"
    outline-variant: "#C4C6CF"
    inverse-surface: "#2F3033"
    inverse-on-surface: "#F2F0F4"
    inverse-primary: "#B0C7F3"
  dark:
    primary: "#B0C7F3"
    on-primary: "#173154"
    primary-container: "#0F2A4D"
    on-primary-container: "#D5E3FF"
    secondary: "#F6BE39"
    on-secondary: "#402D00"
    secondary-container: "#C59300"
    on-secondary-container: "#37332E"
    tertiary: "#F6BA8A"
    on-tertiary: "#4B2704"
    tertiary-container: "#432100"
    on-tertiary-container: "#FFDCC2"
    error: "#FFB4AB"
    on-error: "#690005"
    error-container: "#93000A"
    on-error-container: "#FFDAD6"
    background: "#121316"
    on-background: "#E3E2E5"
    surface: "#121316"
    surface-dim: "#121316"
    surface-bright: "#38393C"
    surface-container-lowest: "#0D0E11"
    surface-container-low: "#1A1B1E"
    surface-container: "#1F2022"
    surface-container-high: "#292A2D"
    surface-container-highest: "#343537"
    on-surface: "#E3E2E5"
    surface-variant: "#44474E"
    on-surface-variant: "#C4C6CF"
    outline: "#8E9099"
    outline-variant: "#44474E"
    inverse-surface: "#E3E2E5"
    inverse-on-surface: "#2F3033"
    inverse-primary: "#485F85"
```

## Typography

Pasangan huruf menggunakan **Gelasio** untuk judul utama dan tajuk bagian (`headline` / `display`) guna menghadirkan karakter akademik yang klasik, **Lato** untuk teks isi, navigasi, tabel, dan kontrol (`body` / `label`) agar sangat mudah dibaca pada ukuran kecil, serta **Spline Sans Mono** untuk kode mata kuliah, NIM, nomor surat, dan angka tabular (`mono`).

Setiap ukuran di atas `32px` memiliki padanan `-mobile` untuk layar ponsel 360 px.

```yaml
fontFamilies:
  display: "Gelasio"
  headline: "Gelasio"
  body: "Lato"
  label: "Lato"
  mono: "Spline Sans Mono"
typography:
  display-lg:
    fontFamily: "Gelasio"
    fontSize: 44px
    fontWeight: 700
    lineHeight: 52px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Gelasio"
    fontSize: 30px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.25px
  display-md:
    fontFamily: "Gelasio"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 44px
    letterSpacing: -0.25px
  display-md-mobile:
    fontFamily: "Gelasio"
    fontSize: 26px
    fontWeight: 700
    lineHeight: 34px
    letterSpacing: 0px
  headline-lg:
    fontFamily: "Gelasio"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 36px
    letterSpacing: 0px
  headline-md:
    fontFamily: "Gelasio"
    fontSize: 22px
    fontWeight: 600
    lineHeight: 30px
    letterSpacing: 0px
  headline-sm:
    fontFamily: "Lato"
    fontSize: 18px
    fontWeight: 700
    lineHeight: 26px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Lato"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "Lato"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0.1px
  body-sm:
    fontFamily: "Lato"
    fontSize: 12px
    fontWeight: 400
    lineHeight: 18px
    letterSpacing: 0.2px
  label-lg:
    fontFamily: "Lato"
    fontSize: 14px
    fontWeight: 700
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Lato"
    fontSize: 12px
    fontWeight: 700
    lineHeight: 16px
    letterSpacing: 0.25px
  label-sm:
    fontFamily: "Lato"
    fontSize: 12px
    fontWeight: 700
    lineHeight: 14px
    letterSpacing: 0.3px
  mono-md:
    fontFamily: "Spline Sans Mono"
    fontSize: 13px
    fontWeight: 500
    lineHeight: 18px
    letterSpacing: 0px
```

Font dimuat dari Google Fonts: `Gelasio:wght@600;700`, `Lato:wght@400;700`, `Spline+Sans+Mono:wght@500`, serta ikon `Material+Symbols+Outlined:wght,FILL@100..700,0..1`.

## Layout & Spacing

Portal publik menggunakan kontainer terpusat maksimal `1280px` (nyaman pada viewport `1366px`) dengan padding horizontal `16px` pada layar kecil (`360px`) dan `32px` pada desktop (`lg:`). Halaman admin menggunakan tata letak sidebar tetap `260px` di desktop yang melipat menjadi laci navigasi pada layar kecil (`360px`). Skala spasi berbasis kelipatan `4px` / `8px` menjaga ritme vertikal yang konsisten di seluruh halaman.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 48px
  section-lg: 64px
  page-margin: 24px
```

## Elevation & Depth

Hierarki kedalaman dibangun melalui **Tonal Layers** (perbedaan kontras permukaan `surface` → `surface-container-lowest` → `surface-container-low`) dipadukan dengan garis tepi tipis berkejelasan lembut (`outline-variant`). Bayangan lembut (`shadow-sm` / `shadow-md`) hanya digunakan pada elemen mengambang seperti modal detail, dropdown, dan kartu login.

## Shapes

Sudut membulat dirancang tegas namun ramah: `4px` untuk lencana dan tag, `8px` untuk tombol dan kolom input, `12px` untuk kartu konten dan tabel admin, serta `9999px` untuk pil filter dan avatar.

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Animasi bersifat tenang, cepat, dan fungsional. Transisi warna dan status tombol berlangsung dalam `120ms`, sedangkan kemunculan panel atau modal menggunakan kurva deselerasi `220ms`. Tidak ada animasi dekoratif yang berulang.

```yaml
motion:
  state-change:
    duration: 120ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 220ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Components

Komponen kanonik didefinisikan oleh sistem desain Stitch dengan penanda `data-component-id`, `data-component-type`, `data-component-variant`, dan komentar `<!-- COMPONENT: name -->`.

### Badge (`badge`)
- `badge-status` — `rounded-sm bg-light-primary-container text-light-on-primary-container font-label text-label-sm`
- `badge-gold` — `rounded-sm bg-light-secondary-container text-light-on-secondary-container`
- `badge-success` / `badge-warning` / `badge-error` — `bg-success-container` / `bg-warning-container` / `bg-light-error-container`
- `badge-numeric`, `badge-dot`

### Button (`button`)
- `button-primary` — `px-gutter-lg py-3 rounded bg-light-primary-container text-light-on-primary font-label text-label-lg hover:bg-light-primary`
- `button-secondary`, `button-tertiary` (border `outline-variant`, teks `light-primary`), `button-destructive`
- `button-icon`, `button-with-icon` (ikon Material Symbols `text-headline-sm` + label `label-lg`)
- `button-primary-disabled`

### Card (`card`)
- `card-elevated` — `bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden shadow-sm`
- `card-action`, `card-interactive`
- KPI stat card admin: ikon di kanan, angka `text-display-md-mobile tabular-nums` berwarna `light-primary`, keterangan `text-body-sm`.

### Input Field (`input-field`)
- `input-field-text`, `input-field-icon`, `input-field-search`, `input-field-error`
- `flex flex-col gap-gutter-xs`; label `font-label text-label-md text-light-on-surface`
- Input `px-gutter-md py-2.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary`; ikon di kiri dengan `absolute left-3` dan `pl-10`.

### Table (`table`)
- `table-standard`, `table-interactive`
- Pembungkus `bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-x-auto shadow-sm`
- Header `bg-light-surface-container-low border-b border-light-outline-variant`, sel `font-label text-label-md`; baris `divide-y divide-light-outline-variant`, sel isi `py-3.5` / `py-3`, tanggal & jam `font-mono tabular-nums`; aksi edit/hapus berupa tombol ikon `p-1.5 rounded`.

### Pola Tata Letak Tambahan dari Halaman
- **Top Strip / Navbar Publik:** `bg-light-primary-container text-light-on-primary border-b-2 border-gold`, kontainer `max-w-[1280px]`, logo kotak `w-9 h-9 rounded bg-gold-bright`.
- **Sidebar Admin:** `lg:w-[260px] bg-light-primary-container text-light-on-primary`; item aktif `bg-light-primary text-gold-bright border-l-4 border-gold-bright`; pada mobile digantikan topbar `lg:hidden` + tombol `menu` yang membuka laci.
- **Kartu Login:** `max-w-md` dengan garis aksen atas `h-1.5 bg-gold-bright`, ikon `lock` dalam lingkaran, dan tombol `button-primary` penuh.
- **Status Seminar:** lencana "Siap" (`success-container`) dan "Menunggu Berkas" (`warning-container`).

## Voice & Content Strategy

- **Nada Suara:** Resmi, akademik, lugas, dan informatif dalam Bahasa Indonesia baku (EYD). Menghindari kata-kata hiperbolis atau jargon pemasaran.
- **Kapitalisasi:** *Title Case* untuk judul halaman, nama program studi, dan item menu; *Sentence case* untuk ringkasan berita, deskripsi fasilitas, dan pesan status.
- **Label Aksi:** Gunakan frasa kata kerja yang jelas (`Lihat Jadwal Seminar`, `Unduh Panduan Akademik`, `Simpan Data`, `Masuk ke Dashboard`).
- **Format Angka & Tanggal:** Gunakan format tanggal Indonesia (`24 Desember 2026`, `09.00–11.30 WIB`) dan penomoran standar Indonesia dengan `tabular-nums` pada tabel dan statistik.
