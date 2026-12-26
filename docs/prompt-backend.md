# Prompt Backend — Portal Pascasarjana
Acuan: `AGENTS.md` dan `docs/PRD.md`.
Bangun backend Laravel sesuai PRD:
- Migration, seeder, dan model Eloquent (kompatibel MySQL & PostgreSQL).
- Auth login, RBAC (admin/editor), Form Request, dan Policy.
- CRUD admin + modul khusus (seminars, study programs, facilities, news, announcements).
- Upload berkas memakai `FILESYSTEM_DISK`.
- Sertakan feature test dan pastikan `php artisan test` lulus.