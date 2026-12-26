<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\Seminar;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Seeder;

class PortalContentSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();

        $records = [
            [News::class, 'pembukaan-semester-ganjil-pascasarjana', [
                'title' => 'Pembukaan Semester Ganjil Sekolah Pascasarjana',
                'excerpt' => 'Sekolah Pascasarjana membuka semester ganjil dengan pembaruan kurikulum dan layanan akademik.',
                'body' => 'Pembukaan semester ganjil ditandai dengan sambutan pimpinan, pengarahan akademik, dan pemaparan layanan riset bagi mahasiswa S2 serta S3.',
                'published_at' => '2026-01-15 09:00:00',
            ]],
            [News::class, 'peningkatan-kolaborasi-riset-internasional', [
                'title' => 'Peningkatan Kolaborasi Riset Internasional',
                'excerpt' => 'Program magister dan doktor memperluas jejaring kerja sama dengan perguruan tinggi mitra.',
                'body' => 'Kolaborasi riset internasional terbuka bagi dosen dan mahasiswa melalui skema pendampingan publikasi dan kunjungan akademik.',
                'published_at' => '2026-02-03 10:00:00',
            ]],
            [Announcement::class, 'jadwal-pendaftaran-seminar-proposal', [
                'title' => 'Jadwal Pendaftaran Seminar Proposal Semester Ganjil',
                'body' => 'Mahasiswa yang akan mengajukan seminar proposal wajib melengkapi berkas persyaratan melalui koordinator program studi sebelum batas waktu yang ditentukan.',
                'published_at' => '2026-01-20 08:00:00',
            ]],
            [Announcement::class, 'pembaruan-panduan-tesis-dan-disertasi', [
                'title' => 'Pembaruan Panduan Penulisan Tesis dan Disertasi',
                'body' => 'Panduan terbaru mencakup format sitasi, proses persetujuan pembimbing, dan ketentuan ujian akhir.',
                'published_at' => '2026-02-10 08:00:00',
            ]],
            [StudyProgram::class, 'magister-manajemen-pendidikan', [
                'name' => 'Magister Manajemen Pendidikan',
                'degree' => StudyProgram::DEGREE_S2,
                'accreditation' => 'Unggul',
                'summary' => 'Program magister yang menyiapkan pemimpin dan peneliti di bidang manajemen serta kebijakan pendidikan.',
                'requirements' => 'Sarjana (S1) dari perguruan tinggi terakreditasi, transkrip nilai, dan surat rekomendasi.',
            ]],
            [StudyProgram::class, 'magister-teknologi-informasi', [
                'name' => 'Magister Teknologi Informasi',
                'degree' => StudyProgram::DEGREE_S2,
                'accreditation' => 'A',
                'summary' => 'Program magister yang berfokus pada rekayasa perangkat lunak, analitik data, dan sistem informasi.',
                'requirements' => 'Sarjana (S1) bidang komputer atau related, transkrip nilai, dan portofolio karya.',
            ]],
            [StudyProgram::class, 'doktor-ilmu-pendidikan', [
                'name' => 'Doktor Ilmu Pendidikan',
                'degree' => StudyProgram::DEGREE_S3,
                'accreditation' => 'Unggul',
                'summary' => 'Program doktor yang menghasilkan peneliti dan pemikir kebijakan pendidikan tingkat lanjut.',
                'requirements' => 'Magister (S2) terakreditasi, proposal riset awal, dan surat rekomendasi akademik.',
            ]],
            [StudyProgram::class, 'doktor-ilmu-manajemen', [
                'name' => 'Doktor Ilmu Manajemen',
                'degree' => StudyProgram::DEGREE_S3,
                'accreditation' => 'A',
                'summary' => 'Program doktor yang mengkaji teori dan praktik manajemen strategis serta tata kelola organisasi.',
                'requirements' => 'Magister (S2) bidang manajemen atau sejenis, proposal disertasi, dan wawancara akademik.',
            ]],
            [Facility::class, 'perpustakaan-pascasarjana', [
                'name' => 'Perpustakaan Pascasarjana',
                'description' => 'Koleksi buku, jurnal ilmiah, dan akses basis data riset untuk mahasiswa serta dosen.',
            ]],
            [Facility::class, 'laboratorium-riset-dan-data', [
                'name' => 'Laboratorium Riset dan Data',
                'description' => 'Fasilitas komputasi dan analisis data untuk mendukung penelitian tesis dan disertasi.',
            ]],
            [Facility::class, 'ruang-seminar-dan-konferensi', [
                'name' => 'Ruang Seminar dan Konferensi',
                'description' => 'Ruang dengan perlengkapan presentasi untuk seminar proposal, hasil, dan kuliah umum.',
            ]],
            [Seminar::class, 'seminar-proposal-manajemen-pendidikan', [
                'title' => 'Seminar Proposal Magister Manajemen Pendidikan',
                'speaker' => 'Dr. Ratna Wijaya, M.Pd.',
                'degree_level' => Seminar::LEVEL_S2,
                'event_date' => '2026-03-12 09:00:00',
                'location' => 'Ruang Seminar A, Gedung Pascasarjana',
                'summary' => 'Penyampaian proposal tesis mahasiswa S2 dengan diskusi dan masukan dari dosen penguji.',
            ]],
            [Seminar::class, 'seminar-hasil-doktor-ilmu-pendidikan', [
                'title' => 'Seminar Hasil Doktor Ilmu Pendidikan',
                'speaker' => 'Prof. Dr. Hendra Kusuma, M.Pd.',
                'degree_level' => Seminar::LEVEL_S3,
                'event_date' => '2026-03-19 13:00:00',
                'location' => 'Aula Utama, Gedung Pascasarjana',
                'summary' => 'Presentasi progres penelitian disertasi dan evaluasi oleh tim pembimbing serta penguji.',
            ]],
            [Seminar::class, 'kuliah-umum-riset-terbuka', [
                'title' => 'Kuliah Umum: Arah Riset Terbuka dan Kolaborasi Global',
                'speaker' => 'Prof. Dr. Maya Santoso',
                'degree_level' => Seminar::LEVEL_UMUM,
                'event_date' => '2026-04-02 10:00:00',
                'location' => 'Aula Utama, Gedung Pascasarjana',
                'summary' => 'Kuliah umum yang terbuka untuk mahasiswa, dosen, dan masyarakat umum.',
            ]],
        ];

        foreach ($records as [$model, $slug, $overrides]) {
            $attributes = array_merge(
                $model::factory()->for($admin)->raw(),
                $overrides,
                ['slug' => $slug]
            );

            $model::firstOrCreate(['slug' => $slug], $attributes);
        }
    }
}
