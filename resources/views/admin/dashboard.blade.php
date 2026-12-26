@extends('layouts.admin')

@section('title', 'Dashboard Pengelola — Universitas Nusantara')

@section('content')
    <!-- Top Header Bar -->
    <header class="bg-light-surface-container-lowest border-b border-light-outline-variant px-gutter-md lg:px-gutter-xl py-gutter-md flex flex-wrap items-center justify-between gap-gutter-md">
      <div>
        <h1 class="font-headline text-headline-lg text-light-primary">Dashboard Pengelola</h1>
        <p class="font-body text-body-sm text-light-on-surface-variant">Pemantauan konten, jadwal seminar, dan aktivitas terbaru.</p>
      </div>
      <div class="flex items-center gap-gutter-sm bg-light-surface-container-low px-3 py-2 rounded border border-light-outline-variant">
        <div class="w-8 h-8 rounded-full bg-light-primary-container text-gold-bright flex items-center justify-center font-label text-label-md">HW</div>
        <div class="flex flex-col">
          <span class="font-label text-label-md text-light-on-surface">{{ auth()->user()?->name }}</span>
          <span class="font-body text-body-sm text-light-on-surface-variant">{{ ucfirst(auth()->user()?->role ?? 'editor') }}</span>
        </div>
      </div>
    </header>

    <main class="flex-1 p-gutter-md lg:p-gutter-xl flex flex-col gap-gutter-xl">
      <!-- KPI Stat Cards -->
      <section aria-label="Statistik Portal" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-md">
        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-xs">
          <div class="flex items-center justify-between">
            <span class="font-label text-label-md text-light-on-surface-variant">Total Berita &amp; Pengumuman</span>
            <span class="material-symbols-outlined text-light-primary" aria-hidden="true">newspaper</span>
          </div>
          <div class="font-headline text-display-md-mobile text-light-primary tabular-nums">128</div>
          <span class="font-body text-body-sm text-success">+6 publikasi bulan ini</span>
        </div>

        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-xs">
          <div class="flex items-center justify-between">
            <span class="font-label text-label-md text-light-on-surface-variant">Seminar Terjadwal</span>
            <span class="material-symbols-outlined text-light-secondary" aria-hidden="true">event_note</span>
          </div>
          <div class="font-headline text-display-md-mobile text-light-primary tabular-nums">12</div>
          <span class="font-body text-body-sm text-light-on-surface-variant">4 Ujian Promosi Doktor</span>
        </div>

        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-xs">
          <div class="flex items-center justify-between">
            <span class="font-label text-label-md text-light-on-surface-variant">Program Studi S2 &amp; S3</span>
            <span class="material-symbols-outlined text-light-primary" aria-hidden="true">school</span>
          </div>
          <div class="font-headline text-display-md-mobile text-light-primary tabular-nums">14</div>
          <span class="font-body text-body-sm text-light-on-surface-variant">8 Magister • 6 Doktor</span>
        </div>
      </section>

      <!-- Two-Column Content: Seminar Mendatang & Aktivitas Terbaru -->
      <div x-data="{ bulan: 'Desember' }" class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
        <!-- Tabel Ringkas Seminar -->
        <section class="lg:col-span-7 flex flex-col gap-gutter-md">
          <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
            <h2 class="font-headline text-headline-md text-light-primary">Agenda Seminar Terdekat</h2>
            <div class="flex items-center gap-gutter-md">
              <select x-model="bulan" aria-label="Filter bulan agenda seminar" class="bg-light-surface-container-lowest border border-light-outline-variant rounded px-3 py-1.5 font-label text-label-md text-light-on-surface focus:border-light-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
                <option value="Desember">Desember</option>
                <option value="Januari">Januari</option>
              </select>
              <a href="{{ route('admin.kelola-data', ['modul' => 'seminar']) }}" class="font-label text-label-md text-light-primary hover:text-light-secondary">Kelola Jadwal</a>
            </div>
          </div>
          <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-x-auto shadow-sm">
            <table class="w-full text-left border-collapse min-w-[480px]">
              <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                <tr>
                  <th scope="col" class="px-2.5 py-3 font-label text-label-md text-light-on-surface">Tanggal</th>
                  <th scope="col" class="px-2.5 py-3 font-label text-label-md text-light-on-surface">Jam</th>
                  <th scope="col" class="px-2.5 py-3 font-label text-label-md text-light-on-surface">Mahasiswa</th>
                  <th scope="col" class="px-2.5 py-3 font-label text-label-md text-light-on-surface">Jenis</th>
                  <th scope="col" class="px-2.5 py-3 font-label text-label-md text-light-on-surface">Status</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-light-outline-variant">
                <template x-for="agenda in [
                  { bulan: 'Desember', tanggal: '28 Des', jam: '09.00', mahasiswa: 'Raka Pratama, M.Si.', jenis: 'Promosi Doktor', status: 'Siap', siap: true },
                  { bulan: 'Desember', tanggal: '29 Des', jam: '13.00', mahasiswa: 'Siti Rahmawati, S.Pd.', jenis: 'Seminar Hasil', status: 'Siap', siap: true },
                  { bulan: 'Desember', tanggal: '30 Des', jam: '10.00', mahasiswa: 'Drs. Agus Setiawan, M.M.', jenis: 'Seminar Proposal', status: 'Menunggu Berkas', siap: false },
                  { bulan: 'Januari', tanggal: '06 Jan', jam: '09.30', mahasiswa: 'Nadia Kusuma, M.T.', jenis: 'Promosi Doktor', status: 'Siap', siap: true },
                  { bulan: 'Januari', tanggal: '12 Jan', jam: '14.00', mahasiswa: 'Bima Mahendra, S.E.', jenis: 'Seminar Proposal', status: 'Menunggu Berkas', siap: false }
                ]" :key="agenda.tanggal">
                  <tr x-show="agenda.bulan === bulan">
                    <td class="px-2.5 py-3 font-mono text-body-sm text-light-on-surface tabular-nums whitespace-nowrap" x-text="agenda.tanggal"></td>
                    <td class="px-2.5 py-3 font-mono text-body-sm text-light-on-surface-variant tabular-nums whitespace-nowrap" x-text="agenda.jam"></td>
                    <td class="px-2.5 py-3 font-body text-body-md" x-text="agenda.mahasiswa"></td>
                    <td class="px-2.5 py-3 font-body text-body-sm text-light-on-surface-variant" x-text="agenda.jenis"></td>
                    <td class="px-2.5 py-3">
                      <span class="inline-block whitespace-nowrap px-2 py-0.5 rounded-sm font-label text-label-sm" :class="agenda.siap ? 'bg-success-container text-on-success-container' : 'bg-warning-container text-on-warning-container'" x-text="agenda.status"></span>
                    </td>
                  </tr>
                </template>
              </tbody>
            </table>
          </div>
        </section>

        <!-- Pintasan & Log Aktivitas -->
        <section class="lg:col-span-5 flex flex-col gap-gutter-md">
          <h2 class="font-headline text-headline-md text-light-primary">Pintasan</h2>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-sm">
            <a href="{{ route('admin.kelola-data', ['modul' => 'berita']) }}" class="bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-primary rounded-md p-gutter-md flex items-center gap-gutter-sm transition-colors">
              <span class="material-symbols-outlined text-light-primary" aria-hidden="true">add_circle</span>
              <span class="font-label text-label-md text-light-on-surface">Terbitkan Berita</span>
            </a>
            <a href="{{ route('admin.kelola-data', ['modul' => 'pengumuman']) }}" class="bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-primary rounded-md p-gutter-md flex items-center gap-gutter-sm transition-colors">
              <span class="material-symbols-outlined text-light-secondary" aria-hidden="true">campaign</span>
              <span class="font-label text-label-md text-light-on-surface">Buat Pengumuman</span>
            </a>
            <a href="{{ route('admin.kelola-data', ['modul' => 'seminar']) }}" class="bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-primary rounded-md p-gutter-md flex items-center gap-gutter-sm transition-colors">
              <span class="material-symbols-outlined text-light-primary" aria-hidden="true">event</span>
              <span class="font-label text-label-md text-light-on-surface">Tambah Jadwal Seminar</span>
            </a>
            @if (auth()->user()?->isAdmin())
            <a href="{{ route('admin.kelola-data', ['modul' => 'pengguna']) }}" class="bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-primary rounded-md p-gutter-md flex items-center gap-gutter-sm transition-colors">
              <span class="material-symbols-outlined text-light-primary" aria-hidden="true">person_add</span>
              <span class="font-label text-label-md text-light-on-surface">Kelola Pengguna</span>
            </a>
            @endif
          </div>

          <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex flex-col gap-gutter-sm">
            <h3 class="font-label text-label-lg text-light-on-surface">Aktivitas Pembaruan Terakhir</h3>
            <ul class="divide-y divide-light-outline-variant font-body text-body-sm">
              <li class="py-2 flex justify-between gap-2">
                <span class="text-light-on-surface">Pengumuman Yudisium Feb 2027 diterbitkan</span>
                <span class="font-mono text-light-on-surface-variant tabular-nums shrink-0">08.15</span>
              </li>
              <li class="py-2 flex justify-between gap-2">
                <span class="text-light-on-surface">Ruang sidang Raka Pratama diperbarui</span>
                <span class="font-mono text-light-on-surface-variant tabular-nums shrink-0">Kemarin</span>
              </li>
              <li class="py-2 flex justify-between gap-2">
                <span class="text-light-on-surface">Data fasilitas Auditorium Lt. 3 disunting</span>
                <span class="font-mono text-light-on-surface-variant tabular-nums shrink-0">22 Des</span>
              </li>
            </ul>
          </div>
        </section>
      </div>
    </main>
@endsection
