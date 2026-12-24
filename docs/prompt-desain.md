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
# Revisi 1

# Halaman login
- Judul kotak email/nip: ubah jadi Email Institusi. 
- Judul masuk panel admin: ubah jadi "Login Pengelola".
- Contoh email & sandi di halaman: hapus isi. (di laravel aja)
- Tombol login sambungkan ke proses login Laravel (nanti).
- Lupa sandi: ganti jadi teks info "hubungi pengelola sistem".
- Nama kampus: tetap pakai Universitas Nusantara dulu.

# Halaman Dashboard
- Sidebar & topbar: "Panel Admin" -> "Panel Pengelola".
- Judul utama: "Ringkasan Dashboard Admin" -> "Dashboard Pengelola".
- Subjudul header: "Pemantauan konten, jadwal seminar, dan aktivitas terbaru." (hapus tanggal).
- Peran profil: "Super Administrator" -> "Admin".
- Kartu KPI ke-4: hapus "Pengguna Staf Aktif".
- Agenda Terdekat: pakai kolom bulan sederhana.
- Bagian aksi cepat: "Aksi Cepat Pengelola" -> "Pintasan"

# Halaman Kelola Data
- Sidebar: "Panel Admin" -> "Panel Pengelola".
- Hapus baris tab/pil modul di atas kolom pencarian (cukup pakai menu di sidebar kiri).
- Data contoh modul Pengguna: ganti "Super Administrator" -> "Admin", dan "operator program studi, dan pengelola humas" -> "Admin dan Editor".
