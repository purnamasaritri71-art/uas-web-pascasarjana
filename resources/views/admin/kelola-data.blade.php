@extends('layouts.admin')

@section('title', 'Kelola Data Pengelola — Universitas Nusantara')
@section('mobile-title', 'Kelola Data Portal')

@section('content')
@php
$modules = [
    'berita' => [
        'title' => 'Kelola Berita Kampus',
        'desc' => 'Tambah, sunting, dan publikasikan artikel berita akademik Sekolah Pascasarjana.',
        'btn' => 'Tambah Berita Baru',
        'formTitle' => 'Formulir Entri Berita',
        'headers' => ['Judul Berita', 'Kategori', 'Tanggal', 'Status', 'Aksi'],
        'rows' => [
            ['cols' => ['Simposium Nasional Riset Berkelanjutan 2026', 'Simposium', '22 Des 2026'], 'status' => 'Terbit', 'tone' => 'success'],
            ['cols' => ['Akses Jurnal Internasional Terindeks Diperluas', 'Kerja Sama', '18 Des 2026'], 'status' => 'Terbit', 'tone' => 'success'],
            ['cols' => ['Kuliah Umum Tata Kelola Energi Daerah', 'Akademik', '14 Des 2026'], 'status' => 'Draf', 'tone' => 'warning'],
        ],
        'f1' => 'Judul Berita', 'v1' => 'Simposium Nasional Riset Berkelanjutan 2026',
        'f2' => 'Kategori / Jenjang', 'v2' => 'Simposium & Riset',
        'f3' => 'Tanggal / Kode', 'v3' => '22 Des 2026',
        'f4' => 'Ringkasan / Keterangan', 'v4' => 'Lebih dari 180 peneliti pascasarjana mempresentasikan temuan lintas disiplin di Auditorium Utama Universitas Nusantara.',
    ],
    'pengumuman' => [
        'title' => 'Kelola Pengumuman Resmi',
        'desc' => 'Kelola surat edaran, jadwal yudisium, heregistrasi, dan informasi hibah mahasiswa.',
        'btn' => 'Buat Pengumuman Baru',
        'formTitle' => 'Formulir Pengumuman',
        'headers' => ['Judul Pengumuman', 'Prioritas', 'Batas Waktu', 'Status', 'Aksi'],
        'rows' => [
            ['cols' => ['Pendaftaran Yudisium Periode Februari 2027 Dibuka', 'Akademik', '20 Jan 2027'], 'status' => 'Terbit', 'tone' => 'success'],
            ['cols' => ['Heregistrasi Mahasiswa Magister & Doktor Semester Genap', 'Penting', '10 Jan 2027'], 'status' => 'Terbit', 'tone' => 'success'],
            ['cols' => ['Panggilan Ujian Proposal Disertasi Gelombang I', 'Akademik', '05 Jan 2027'], 'status' => 'Draf', 'tone' => 'warning'],
        ],
        'f1' => 'Judul Pengumuman', 'v1' => 'Pendaftaran Yudisium Periode Februari 2027 Dibuka',
        'f2' => 'Prioritas', 'v2' => 'Penting / Akademik',
        'f3' => 'Batas Waktu', 'v3' => '20 Jan 2027',
        'f4' => 'Keterangan Pengumuman', 'v4' => 'Mahasiswa Magister dan Doktor yang telah lulus ujian akhir dapat mengunggah berkas yudisium.',
    ],
    'seminar' => [
        'title' => 'Kelola Jadwal Seminar',
        'desc' => 'Atur jadwal seminar proposal, seminar hasil, dan ujian terbuka promosi doktor.',
        'btn' => 'Tambah Jadwal Seminar',
        'formTitle' => 'Formulir Jadwal Seminar',
        'headers' => ['Judul Penelitian / Disertasi', 'Mahasiswa', 'Jadwal', 'Status', 'Aksi'],
        'rows' => [
            ['cols' => ['Model Ketahanan Ekosistem Pesisir Berbasis Tata Kelola Kolaboratif', 'Raka Pratama, M.Si. (S3)', '24 Des 2026 • 09.00 WIB • Auditorium Lt. 3'], 'status' => 'Terjadwal', 'tone' => 'success'],
            ['cols' => ['Evaluasi Transformasi Digital Manajemen Sekolah Menengah', 'Siti Rahmawati, S.Pd. (S2)', '26 Des 2026 • 13.00 WIB • Ruang Sidang 204'], 'status' => 'Terjadwal', 'tone' => 'success'],
            ['cols' => ['Dinamika Ekonomi Sirkular pada Kawasan Industri Menengah', 'Drs. Agus Setiawan, M.M. (S3)', '29 Des 2026 • 10.00 WIB • Ruang Sidang 102'], 'status' => 'Menunggu Berkas', 'tone' => 'warning'],
        ],
        'field1_multiline' => true,
        'field3_full' => true,
        'field3_multiline' => true,
        'f1' => 'Judul Penelitian / Disertasi', 'v1' => 'Model Ketahanan Ekosistem Pesisir Berbasis Tata Kelola Kolaboratif',
        'f2' => 'Nama Mahasiswa & Jenjang', 'v2' => 'Raka Pratama, M.Si. (S3)',
        'f3' => 'Tanggal, Jam & Ruang', 'v3' => '24 Des 2026 • 09.00 WIB • Auditorium Lt. 3',
        'f4' => 'Tim Promotor / Penguji & Abstrak', 'v4' => 'Promotor: Prof. Dr. Siti Aminah | Ko-Promotor: Dr. Ratna Kusuma, M.Si.',
    ],
    'prodi' => [
        'title' => 'Kelola Program Studi (S2 & S3)',
        'desc' => 'Perbarui daftar program studi Magister dan Doktor, akreditasi, serta ketua program studi.',
        'btn' => 'Tambah Program Studi',
        'formTitle' => 'Formulir Program Studi',
        'headers' => ['Nama Program Studi', 'Jenjang', 'Akreditasi', 'Status', 'Aksi'],
        'rows' => [
            ['cols' => ['Magister Ilmu Lingkungan', 'S2', 'Unggul BAN-PT'], 'status' => 'Aktif', 'tone' => 'success'],
            ['cols' => ['Magister Manajemen Pendidikan', 'S2', 'Baik Sekali'], 'status' => 'Aktif', 'tone' => 'success'],
            ['cols' => ['Doktor Studi Pembangunan', 'S3', 'Unggul BAN-PT'], 'status' => 'Aktif', 'tone' => 'success'],
        ],
        'f1' => 'Nama Program Studi', 'v1' => 'Magister Ilmu Lingkungan',
        'f2' => 'Jenjang & Akreditasi', 'v2' => 'S2 Magister • Unggul BAN-PT',
        'f3' => 'Beban SKS & Lama Studi', 'v3' => '36 SKS • 4 Semester',
        'f4' => 'Deskripsi Singkat & Ketua Prodi', 'v4' => 'Ketua Prodi: Dr. Ratna Kusuma, M.Si. — Fokus pada pengelolaan sumber daya alam berkelanjutan.',
    ],
    'fasilitas' => [
        'title' => 'Kelola Fasilitas Akademik',
        'desc' => 'Kelola data laboratorium, perpustakaan riset, auditorium, dan kapasitas ruang.',
        'btn' => 'Tambah Fasilitas',
        'formTitle' => 'Formulir Data Fasilitas',
        'headers' => ['Nama Fasilitas', 'Lokasi', 'Kapasitas', 'Status', 'Aksi'],
        'rows' => [
            ['cols' => ['Perpustakaan Riset & Ruang Baca', 'Gedung Utama Lt. 2', '120 Kursi'], 'status' => 'Aktif', 'tone' => 'success'],
            ['cols' => ['Auditorium Utama', 'Gedung Pascasarjana Lt. 3', '350 Kursi'], 'status' => 'Aktif', 'tone' => 'success'],
            ['cols' => ['Laboratorium Riset Lingkungan', 'Gedung Riset Lt. 1', '40 Peneliti'], 'status' => 'Pemeliharaan', 'tone' => 'warning'],
        ],
        'f1' => 'Nama Fasilitas', 'v1' => 'Perpustakaan Riset & Ruang Baca',
        'f2' => 'Lokasi Gedung', 'v2' => 'Gedung Utama Lt. 2',
        'f3' => 'Kapasitas', 'v3' => '120 Kursi',
        'f4' => 'Deskripsi Sarana', 'v4' => 'Dilengkapi bilik diskusi kedap suara dan akses penuh ke basis data jurnal internasional.',
    ],
    'pengguna' => [
        'title' => 'Kelola Pengguna & Hak Akses',
        'desc' => 'Atur akun administrator, Admin dan Editor portal.',
        'btn' => 'Tambah Pengguna Baru',
        'formTitle' => 'Formulir Akun Pengguna',
        'headers' => ['Nama Lengkap', 'Peran', 'Surel Institusi', 'Status', 'Aksi'],
        'rows' => [
            ['cols' => ['Dr. Hendra Wijaya, M.Kom.', 'Admin', 'hendra.wijaya@pascasarjana.ac.id'], 'status' => 'Aktif', 'tone' => 'success'],
            ['cols' => ['Dr. Ratna Kusuma, M.Si.', 'Editor', 'ratna.kusuma@pascasarjana.ac.id'], 'status' => 'Aktif', 'tone' => 'success'],
            ['cols' => ['Prof. Dr. Siti Aminah', 'Editor', 'siti.aminah@pascasarjana.ac.id'], 'status' => 'Aktif', 'tone' => 'success'],
        ],
        'field3_full' => true,
        'f1' => 'Nama Lengkap & Gelar', 'v1' => 'Dr. Hendra Wijaya, M.Kom.',
        'f2' => 'Peran / Hak Akses', 'v2' => 'Admin',
        'f3' => 'Surel Institusi', 'v3' => 'hendra.wijaya@pascasarjana.ac.id',
        'f4' => 'Catatan Unit Kerja', 'v4' => 'Pusat Data dan Sistem Informasi Sekolah Pascasarjana.',
    ],
];

$modul = $modul ?? request()->query('modul', 'berita');
if (! array_key_exists($modul, $modules)) {
    $modul = 'berita';
}
$current = $modules[$modul];
@endphp

    <!-- Top Header -->
    <header class="bg-light-surface-container-lowest border-b border-light-outline-variant px-gutter-md lg:px-gutter-xl py-gutter-md flex flex-wrap items-center justify-between gap-gutter-md">
      <div>
        <h1 id="modul-title" class="font-headline text-headline-lg text-light-primary">{{ $current['title'] }}</h1>
        <p id="modul-desc" class="font-body text-body-sm text-light-on-surface-variant">{{ $current['desc'] }}</p>
      </div>
      <!-- COMPONENT: button-with-icon -->
      <button data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" type="button" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded bg-light-primary-container text-light-on-primary font-label text-label-lg hover:bg-light-primary transition-colors duration-state-change cursor-pointer">
        <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">add</span>
        <span data-design-text-token="label-lg" id="btn-add-label">{{ $current['btn'] }}</span>
      </button>
    </header>

    <main class="flex-1 p-gutter-md lg:p-gutter-xl grid grid-cols-1 xl:grid-cols-12 gap-gutter-xl items-start">
      <!-- Data Table (7 cols) -->
      <section class="xl:col-span-7 flex flex-col gap-gutter-md min-w-0">
        <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
          <div class="w-full sm:w-72">
            <!-- COMPONENT: input-field-search -->
            <label data-component-id="input-field-search" data-component-type="input-field" data-component-variant="search" class="flex flex-col gap-gutter-xs">
              <span class="sr-only font-label text-label-md" data-design-text-token="label-md">Cari data</span>
              <div class="relative flex items-center">
                <span class="material-symbols-outlined absolute left-3 text-light-on-surface-variant text-headline-sm pointer-events-none" aria-hidden="true">search</span>
                <input type="search" placeholder="Cari entri dalam tabel..." class="w-full pl-10 pr-gutter-md py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary">
              </div>
            </label>
          </div>
          <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums">Menampilkan {{ count($current['rows']) }} entri</span>
        </div>

        <!-- COMPONENT: table-interactive -->
        <div data-component-id="table-interactive" data-component-type="table" data-component-variant="interactive" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-x-auto shadow-sm">
          <table class="w-full text-left border-collapse min-w-[640px]">
            <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
              <tr id="table-head-row">
                @foreach($current['headers'] as $header)
                  <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-light-on-surface {{ $loop->last ? 'text-right' : '' }}"><span data-design-text-token="label-md">{{ $header }}</span></th>
                @endforeach
              </tr>
            </thead>
            <tbody id="table-body" class="divide-y divide-light-outline-variant">
              @foreach($current['rows'] as $row)
                <tr class="hover:bg-light-surface-container-low transition-colors">
                  <td class="px-gutter-md py-3.5 font-body text-body-md text-light-on-surface max-w-[260px] break-words">{{ $row['cols'][0] }}</td>
                  <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface-variant max-w-[180px] break-words">{{ $row['cols'][1] }}</td>
                  <td class="px-gutter-md py-3.5 font-mono text-mono-md text-light-on-surface-variant tabular-nums max-w-[220px] break-words">{{ $row['cols'][2] }}</td>
                  <td class="px-gutter-md py-3.5"><span class="inline-block whitespace-nowrap px-2 py-0.5 rounded-sm font-label text-label-sm {{ $row['tone'] === 'warning' ? 'bg-warning-container text-on-warning-container' : 'bg-success-container text-on-success-container' }}">{{ $row['status'] }}</span></td>
                  <td class="px-gutter-md py-3.5 text-right">
                    <div class="inline-flex items-center gap-1">
                      <button type="button" aria-label="Ubah data" class="p-1.5 rounded text-light-primary hover:bg-light-surface-container"><span class="material-symbols-outlined text-headline-sm" aria-hidden="true">edit</span></button>
                      <button type="button" aria-label="Hapus data" class="p-1.5 rounded text-light-error hover:bg-light-error-container"><span class="material-symbols-outlined text-headline-sm" aria-hidden="true">delete</span></button>
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </section>

      <!-- Form Kelola Entri (5 cols) -->
      <section class="xl:col-span-5 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
        <div class="flex items-center justify-between border-b border-light-outline-variant pb-gutter-sm">
          <h2 id="form-heading" class="font-headline text-headline-md text-light-primary">{{ $current['formTitle'] }}</h2>
          <span class="px-2.5 py-0.5 rounded-sm bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Mode Sunting</span>
        </div>

        <form class="flex flex-col gap-gutter-md" id="crud-form">
          <label class="flex flex-col gap-gutter-xs">
            <span id="lbl-field-1" class="font-label text-label-md text-light-on-surface">{{ $current['f1'] }}</span>
            @if(! empty($current['field1_multiline']))
              <textarea id="inp-field-1" rows="2" class="w-full px-gutter-md py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary">{{ $current['v1'] }}</textarea>
            @else
              <input id="inp-field-1" type="text" value="{{ $current['v1'] }}" class="w-full px-gutter-md py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary">
            @endif
          </label>

          <div class="grid grid-cols-1 {{ empty($current['field3_full']) ? 'sm:grid-cols-2' : '' }} gap-gutter-md">
            <label class="flex flex-col gap-gutter-xs">
              <span id="lbl-field-2" class="font-label text-label-md text-light-on-surface">{{ $current['f2'] }}</span>
              <input id="inp-field-2" type="text" value="{{ $current['v2'] }}" class="w-full px-gutter-md py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary">
            </label>
            <label class="flex flex-col gap-gutter-xs">
              <span id="lbl-field-3" class="font-label text-label-md text-light-on-surface">{{ $current['f3'] }}</span>
              @if(! empty($current['field3_multiline']))
                <textarea id="inp-field-3" rows="2" class="w-full px-gutter-md py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary">{{ $current['v3'] }}</textarea>
              @else
                <input id="inp-field-3" type="text" value="{{ $current['v3'] }}" class="w-full px-gutter-md py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary">
              @endif
            </label>
          </div>

          <label class="flex flex-col gap-gutter-xs">
            <span id="lbl-field-4" class="font-label text-label-md text-light-on-surface">{{ $current['f4'] }}</span>
            <textarea id="inp-field-4" rows="4" class="w-full px-gutter-md py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary">{{ $current['v4'] }}</textarea>
          </label>

          <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-light-on-surface">Status Publikasi</span>
            <select class="w-full px-gutter-md py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary">
              <option>Terbit / Aktif</option>
              <option>Draf</option>
              <option>Arsip</option>
            </select>
          </label>

          <div class="pt-gutter-sm border-t border-light-outline-variant flex flex-wrap items-center justify-end gap-gutter-sm">
            <!-- COMPONENT: button-tertiary -->
            <button data-component-id="button-tertiary" data-component-type="button" data-component-variant="tertiary" type="reset" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low cursor-pointer">
              <span data-design-text-token="label-lg">Atur Ulang</span>
            </button>
            <!-- COMPONENT: button-primary -->
            <button data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="button" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded bg-light-primary-container text-light-on-primary font-label text-label-lg hover:bg-light-primary cursor-pointer">
              <span data-design-text-token="label-lg">Simpan Perubahan</span>
            </button>
          </div>
        </form>
      </section>
    </main>
@endsection
