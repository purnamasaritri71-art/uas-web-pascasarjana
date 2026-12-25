# PRD - Portal Sekolah Pascasarjana (Project 18)

## 1. Latar Belakang dan Tujuan
Portal resmi Sekolah Pascasarjana sebagai pusat informasi akademik, profil program Magister (S2) dan Doktor (S3), berita/pengumuman, serta jadwal seminar. Konten dikelola melalui panel admin dengan aturan hak akses yang jelas dan siap dideploy ke Laravel 13 + PostgreSQL (Supabase) + Vercel.

## 2. Pengguna 
- Pengunjung (publik): Calon mahasiswa S2/S3, mahasiswa pascasarjana, dosen pembimbing/penguji, alumni, dan masyarakat umum.
- Editor: Mengelola konten publik tertentu (`news`, `announcements`, dan modul khusus `seminars`).
- Admin: Mengelola seluruh konten portal, program studi S2/S3, fasilitas, serta manajemen pengguna (`users`).

## 3. Fitur Publik (Tanpa Login)
- Beranda: Navbar, hero, sambutan pimpinan Sekolah Pascasarjana, ringkasan berita, pengumuman, program studi S2/S3, fasilitas, sorotan jadwal seminar, dan footer.
- Profil Institusi: Visi, misi, dan informasi umum Sekolah Pascasarjana.
- Program Studi (S2 & S3): Daftar dan detail program studi Magister (S2) dan Doktor (S3), termasuk jenjang, akreditasi, ringkasan kurikulum/syarat umum, dan gambar.
- Fasilitas: Daftar dan informasi fasilitas pendukung riset & perkuliahan.
- Berita & Pengumuman: Daftar dengan paginasi, pencarian sederhana, dan halaman detail berbasis `slug` unik.
- Modul Khusus - Jadwal Seminar & Info S2/S3 (`seminars`): Daftar jadwal seminar (seminar proposal, hasil, kuliah umum, dll) dengan filter jenjang/status serta halaman detail seminar.

## 4. Fitur Admin
* Login & logout (tanpa registrasi publik, dengan pembatasan percobaan login).
* Dashboard ringkasan konten.
* CRUD Berita (`news`) & Pengumuman (`announcements`).
* CRUD Modul Khusus Jadwal Seminar (`seminars`).
* CRUD Program Studi S2/S3 (`study_programs`) & Fasilitas (`facilities`) - khusus `admin`.
* Manajemen Pengguna (`users`) - khusus `admin`.
* Login & logout (tanpa registrasi publik, pembatasan percobaan login, akun admin awal diambil dari `.env`).


## 5. Hak Akses (Role-Based Access Control)
- `admin`: Akses penuh ke seluruh modul termasuk `study_programs`, `facilities`, dan manajemen `users`.
- `editor`: Hanya mengelola `news`, `announcements`, dan `seminars`; akses ke manajemen `users` (dan modul khusus `admin`) wajib ditolak di server dengan status **403 Forbidden**.

## 6. Rancangan Data (Minimal 4 Tabel di Luar `users`)
- `users`: `id`, `name`, `email`, `password`, `role` (`admin`/ `editor`), timestamps.
- `news`: `id`, `title`, `slug` (unik), `excerpt`, `body`, `thumbnail`, `published_at`, `user_id`, timestamps.
- `announcements`: `id`, `title`, `slug` (unik), `body`, `published_at`, `user_id`, timestamps.
- `study_programs`: `id`, `name`, `slug` (unik), `degree` (`S2`/ `S3`), `accreditation`, `summary`, `requirements`, `image`, timestamps.
- `facilities`: `id`, `name`, `slug` (unik), `description`, `image`, timestamps.
- `seminars` (Modul Khusus): `id`, `title`, `slug` (unik), `speaker`, `degree_level` (`S2` / `S3` / `Umum`), `event_date`, `location`, `poster`, `summary`, `user_id`, timestamps.

## 7. Kebutuhan Non-Fungsional
* Responsif pada lebar **360 px** (mobile) dan **1366 px** (desktop).
* Validasi di sisi server (Form Request), proteksi CSRF, hash password, paginasi, dan `slug` unik.
* Portabel antara MySQL (lokal) dan PostgreSQL (Supabase): gunakan Eloquent/query builder yang aman (hindari raw SQL, backtick, dan fungsi khusus MySQL), serta penyimpanan berkas via disk konfigurasi (`public` di lokal, S3/Supabase Storage di produksi).

## 8. Di Luar Lingkup
* PMB online / pendaftaran mahasiswa baru penuh, SIAKAD, KRS/KHS, pembayaran SPP, dan sistem manajemen tesis/disertasi.

## 9. Kriteria Selesai
* Konten yang dibuat/diubah di panel admin tampil di halaman publik sesuai aturan akses.
* Modul khusus `seminars` + info S2/S3 tampil di halaman publik dan dapat di-CRUD oleh `admin`/`editor` sesuai kebijakan.
* Feature test lulus (`php artisan test`, minimal 5 test), termasuk pembuktian `editor` mendapat **403** saat mengakses manajemen pengguna.
* Tampilan rapi di lebar **360 px** dan **1366 px**.
* Database berjalan di PostgreSQL Supabase (Data API nonaktif), unggahan gambar di Supabase Storage, dan aplikasi dapat diakses di URL Vercel.
* Feature test lulus (`php artisan test`, minimal 5 test, termasuk `editor` mendapat **403** saat membuka manajemen pengguna).