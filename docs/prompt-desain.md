Rancangan antarmuka web portal Sekolah Pascasarjana, bahasa Indonesia.
Gaya: resmi, akademik, modern, bersih, Warna utama biru tua, aksen kuning emas.

Halaman deskop yang wajib ada:
1. Beranda: navbar, hero, sambutan pimpinan, berita, pengumuman, program studi S2 & S3, fasilitas, sorotan jadwal seminar, dan footer tautan sistem informasi.
2. Daftar dan detail berita/pengumuman.
3. Halaman program studi (S2 & S3) dan fasilitas.
4. Halaman jadwal seminar & detail seminar (modul khusus)
5. Login admin.
6. Dashboard admin dengan sidebar.
7. Tabel dan form kelola berita, pengumuman, jadwal seminar, program studi, fasilitas, dan pengguna.

Gunakan komponen, jarak, dan tipografi yang konsisten di semua halaman, serta pastikan tata letak nyaman di lebar 360 px dan 1366 px.

Catatan revisi (isi setelah uji di Stitch):
# Revisi

## Halaman Program Studi & Fasilitas
- Ganti "Portal Admin" / "Login Admin" menjadi "Portal Pengelola" / "Login Pengelola".
- Hubungkan link "Kurikulum" pada kartu prodi dan tautan dummy (`href="#"`) di footer ke route/URL asli.
- Ambil data prodi dan fasilitas secara dinamis dari database di Laravel.

## Halaman Berita & Pengumuman
- [Stitch] Ganti "Portal Admin" / "Login Admin" menjadi "Portal Pengelola" / "Login Pengelola".
- [Stitch] Samakan angka pada tab "Semua" dengan jumlah artikel yang tampil.
- [Laravel] Aktifkan pencarian judul/isi berita, hubungkan tombol "Unduh Dokumen" & lampiran ke file asli, ambil data dari database, dan ganti tautan `href="#"` di footer dengan route asli.

## Halaman Beranda
- Ganti "Portal Admin" / "Login Admin" menjadi "Portal Pengelola" / "Login Pengelola".
- Ambil data statistik hero, berita, pengumuman, program studi, fasilitas, dan sorotan jadwal seminar dari database di Laravel.
- Ganti tautan dummy (`href="#"`) di footer dengan route/URL asli.