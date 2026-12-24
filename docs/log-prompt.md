- Tugas 1 (`docs/PRD.md`): Menyusun dan merapikan PRD Portal Sekolah Pascasarjana (fitur publik, modul khusus seminars & info S2/S3, RBAC admin/editor, skema tabel, kriteria selesai).
- Tugas 2 (`AGENTS.md`, `docs/prompt-desain.md`): Menyiapkan aturan agen Laravel 13/PostgreSQL dan prompt desain.

## Revisi: 
- Halaman Login (Stitch): ACC; label, judul, input kosong, info lupa sandi, dan nama kampus sesuai, sisa `<title>` belum diubah. 
- Halaman Login (Stitch): ACC; `<title>` diubah ke "Login Pengelola — Universitas Nusantara" (tata letak, label, input kosong, info lupa sandi, dan nama kampus tetap).
- Dashboard (Stitch) — ACC: `<title` Universitas Nusantara (di UI masih "Sekolah Pascasarjana"), label "Panel Pengelola" & "Dashboard Pengelola", subjudul tanpa tanggal, peran "Admin", KPI ke-4 dihapus, "Pintasan", filter bulan (Desember–Januari) + kolom Tanggal/Jam; bulan dinamis ke Laravel.
- Halaman Kelola Data (Stitch): ACC; `<title>` diubah ke "Kelola Data Pengelola — Universitas Nusantara", sidebar "Panel Pengelola", tab/pil modul dihapus, peran contoh Pengguna jadi "Admin" dan "Admin dan Editor".
- Halaman Jadwal & Detail Seminar (Stitch): ACC; `<title>` diubah ke "Jadwal & Detail Seminar — Universitas Nusantara", label "Portal Pengelola"/"Login Pengelola", pencarian & filter + empty state, aksi "Daftar Hadir Peserta" & "Ringkasan PDF", link footer pakai URL/rute asli, dan label placeholder ringkasan header dibersihkan (sinkron DB disiapkan di Laravel).

