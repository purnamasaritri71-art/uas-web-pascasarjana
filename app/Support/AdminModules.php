<?php

namespace App\Support;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\Seminar;
use App\Models\StudyProgram;
use App\Models\User;
use InvalidArgumentException;

class AdminModules
{
    public static function all(): array
    {
        return [
            'berita' => [
                'model' => News::class,
                'resource' => 'admin.news',
                'title' => 'Kelola Berita Kampus',
                'desc' => 'Tambah, sunting, dan publikasikan artikel berita akademik Sekolah Pascasarjana.',
                'button' => 'Tambah Berita Baru',
                'formTitle' => 'Formulir Entri Berita',
                'headers' => ['Judul Berita', 'Ringkasan', 'Tanggal Terbit', 'Status', 'Aksi'],
                'search' => ['title', 'excerpt', 'body'],
                'order' => ['published_at', 'desc'],
                'image' => 'thumbnail',
                'fields' => [
                    'title' => ['label' => 'Judul Berita', 'type' => 'text', 'required' => true],
                    'slug' => ['label' => 'Slug (opsional)', 'type' => 'text', 'help' => 'Dibuat otomatis dari judul jika dikosongkan.'],
                    'excerpt' => ['label' => 'Ringkasan', 'type' => 'textarea', 'rows' => 2, 'required' => true],
                    'body' => ['label' => 'Isi Berita', 'type' => 'textarea', 'rows' => 5, 'required' => true],
                    'published_at' => ['label' => 'Tanggal Terbit', 'type' => 'datetime-local'],
                    'thumbnail' => ['label' => 'Gambar Sampul', 'type' => 'file'],
                ],
            ],
            'pengumuman' => [
                'model' => Announcement::class,
                'resource' => 'admin.announcements',
                'title' => 'Kelola Pengumuman Resmi',
                'desc' => 'Kelola surat edaran, jadwal yudisium, heregistrasi, dan informasi hibah mahasiswa.',
                'button' => 'Buat Pengumuman Baru',
                'formTitle' => 'Formulir Pengumuman',
                'headers' => ['Judul Pengumuman', 'Isi Pengumuman', 'Tanggal Terbit', 'Status', 'Aksi'],
                'search' => ['title', 'body'],
                'order' => ['published_at', 'desc'],
                'fields' => [
                    'title' => ['label' => 'Judul Pengumuman', 'type' => 'text', 'required' => true],
                    'slug' => ['label' => 'Slug (opsional)', 'type' => 'text', 'help' => 'Dibuat otomatis dari judul jika dikosongkan.'],
                    'body' => ['label' => 'Isi Pengumuman', 'type' => 'textarea', 'rows' => 5, 'required' => true],
                    'published_at' => ['label' => 'Tanggal Terbit', 'type' => 'datetime-local'],
                ],
            ],
            'seminar' => [
                'model' => Seminar::class,
                'resource' => 'admin.seminars',
                'title' => 'Kelola Jadwal Seminar',
                'desc' => 'Atur jadwal seminar proposal, seminar hasil, kuliah umum, dan ujian terbuka.',
                'button' => 'Tambah Jadwal Seminar',
                'formTitle' => 'Formulir Jadwal Seminar',
                'headers' => ['Judul Seminar', 'Pembicara', 'Jenjang', 'Waktu', 'Aksi'],
                'search' => ['title', 'speaker', 'location', 'summary'],
                'order' => ['event_date', 'asc'],
                'image' => 'poster',
                'fields' => [
                    'title' => ['label' => 'Judul Seminar', 'type' => 'text', 'required' => true],
                    'slug' => ['label' => 'Slug (opsional)', 'type' => 'text', 'help' => 'Dibuat otomatis dari judul jika dikosongkan.'],
                    'speaker' => ['label' => 'Pembicara / Penyaji', 'type' => 'text', 'required' => true],
                    'degree_level' => ['label' => 'Jenjang', 'type' => 'select', 'options' => ['S2' => 'S2 Magister', 'S3' => 'S3 Doktor', 'Umum' => 'Umum'], 'required' => true],
                    'event_date' => ['label' => 'Tanggal & Waktu', 'type' => 'datetime-local', 'required' => true],
                    'location' => ['label' => 'Lokasi', 'type' => 'text', 'required' => true],
                    'summary' => ['label' => 'Ringkasan', 'type' => 'textarea', 'rows' => 3],
                    'poster' => ['label' => 'Poster', 'type' => 'file'],
                ],
            ],
            'prodi' => [
                'model' => StudyProgram::class,
                'resource' => 'admin.study-programs',
                'title' => 'Kelola Program Studi (S2 & S3)',
                'desc' => 'Perbarui daftar program studi Magister dan Doktor, akreditasi, dan syarat umum.',
                'button' => 'Tambah Program Studi',
                'formTitle' => 'Formulir Program Studi',
                'headers' => ['Nama Program Studi', 'Jenjang', 'Akreditasi', 'Ringkasan', 'Aksi'],
                'search' => ['name', 'summary', 'accreditation'],
                'order' => ['name', 'asc'],
                'image' => 'image',
                'fields' => [
                    'name' => ['label' => 'Nama Program Studi', 'type' => 'text', 'required' => true],
                    'slug' => ['label' => 'Slug (opsional)', 'type' => 'text', 'help' => 'Dibuat otomatis dari nama jika dikosongkan.'],
                    'degree' => ['label' => 'Jenjang', 'type' => 'select', 'options' => ['S2' => 'Magister (S2)', 'S3' => 'Doktor (S3)'], 'required' => true],
                    'accreditation' => ['label' => 'Akreditasi', 'type' => 'text'],
                    'summary' => ['label' => 'Ringkasan Kurikulum', 'type' => 'textarea', 'rows' => 3, 'required' => true],
                    'requirements' => ['label' => 'Syarat Umum', 'type' => 'textarea', 'rows' => 3],
                    'image' => ['label' => 'Gambar Program Studi', 'type' => 'file'],
                ],
            ],
            'fasilitas' => [
                'model' => Facility::class,
                'resource' => 'admin.facilities',
                'title' => 'Kelola Fasilitas Akademik',
                'desc' => 'Kelola data laboratorium, perpustakaan riset, auditorium, dan sarana pendukung.',
                'button' => 'Tambah Fasilitas',
                'formTitle' => 'Formulir Data Fasilitas',
                'headers' => ['Nama Fasilitas', 'Deskripsi', 'Gambar', 'Diperbarui', 'Aksi'],
                'search' => ['name', 'description'],
                'order' => ['name', 'asc'],
                'image' => 'image',
                'fields' => [
                    'name' => ['label' => 'Nama Fasilitas', 'type' => 'text', 'required' => true],
                    'slug' => ['label' => 'Slug (opsional)', 'type' => 'text', 'help' => 'Dibuat otomatis dari nama jika dikosongkan.'],
                    'description' => ['label' => 'Deskripsi Sarana', 'type' => 'textarea', 'rows' => 4, 'required' => true],
                    'image' => ['label' => 'Gambar Fasilitas', 'type' => 'file'],
                ],
            ],
            'pengguna' => [
                'model' => User::class,
                'resource' => 'admin.users',
                'title' => 'Kelola Pengguna & Hak Akses',
                'desc' => 'Atur akun administrator dan editor portal.',
                'button' => 'Tambah Pengguna Baru',
                'formTitle' => 'Formulir Akun Pengguna',
                'headers' => ['Nama Lengkap', 'Peran', 'Surel Institusi', 'Dibuat', 'Aksi'],
                'search' => ['name', 'email'],
                'order' => ['name', 'asc'],
                'fields' => [
                    'name' => ['label' => 'Nama Lengkap', 'type' => 'text', 'required' => true],
                    'email' => ['label' => 'Surel Institusi', 'type' => 'email', 'required' => true],
                    'role' => ['label' => 'Peran / Hak Akses', 'type' => 'select', 'options' => ['admin' => 'Admin', 'editor' => 'Editor'], 'required' => true],
                    'password' => ['label' => 'Kata Sandi', 'type' => 'password', 'requiredOnCreate' => true, 'help' => 'Kosongkan saat menyunting jika tidak diubah.'],
                    'password_confirmation' => ['label' => 'Konfirmasi Kata Sandi', 'type' => 'password', 'requiredOnCreate' => true],
                ],
            ],
        ];
    }

    public static function get(string $key): array
    {
        $modules = self::all();

        if (! array_key_exists($key, $modules)) {
            throw new InvalidArgumentException("Modul admin tidak dikenal: {$key}");
        }

        return $modules[$key];
    }
}
