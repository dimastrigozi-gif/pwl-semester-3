# ArenaHub

Website turnamen esport sederhana untuk tugas mata kuliah Pemrograman Web Lanjut. Dibuat dengan Laravel, PHP, dan Blade. Tampilan memakai Tailwind CSS lewat CDN, jadi tidak perlu install npm.

## Teknologi

- Laravel 13 + PHP 8.3
- Blade
- Tailwind CSS CDN
- MySQL (test memakai SQLite in-memory)

## Cara Menjalankan

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan serve
```

Buka `http://127.0.0.1:8000`.

## Akun Demo

- Super Admin: `admin@arenahub.id` / `password` (atau buka `/masuk-superadmin`)
- Penyelenggara: `organizer@arenahub.id` / `password`
- Peserta: `budi.santoso@email.com` / `password`

## Halaman Utama

- `/` - landing page
- `/daftar-turnamen`, `/turnamen`, `/cari-turnamen` - katalog turnamen
- `/turnamen/{id}` - detail turnamen
- `/turnamen/{id}/daftar` - pendaftaran
- `/turnamen/{id}/bayar` - pembayaran
- `/turnamen-saya`, `/jadwal`, `/profil`, `/pengaturan`, `/dashboard` - area peserta
- `/signin`, `/signup`, `/logout` - autentikasi
- `/dashboard/penyelenggara`, `/organizer/*` - area penyelenggara
- `/dashboard/admin*` - area admin
- `/api/tournaments`, `/api/tournaments/{id}` - API JSON

## Struktur Modular

- `app/Modules/PublicPages` - halaman publik dan katalog turnamen
- `app/Modules/Authentication` - login, register, logout, user
- `app/Modules/Participants` - controller, service, dan route peserta
- `app/Modules/Organizers` - controller, request, service, dan route penyelenggara
- `app/Modules/Admin` - controller, service, dan route admin
- `app/Modules/Tournaments` - model, service katalog/paket, API, resource
- `app/Modules/Registrations` - pendaftaran turnamen
- `app/Modules/Payments` - pembayaran, wallet, escrow
- `app/Modules/Matches` - bracket dan pertandingan
- `app/Modules/Notifications`, `ActivityLogs`, `Teams`, `Games` - domain pendukung
- `app/Shared` - middleware dan helper lintas modul
- `resources/views` - view terpisah per role (`superadmin`, `organizer`, `participant`, `public`, `auth`) dengan komponen di `components/*`
- `routes/web.php` dan `routes/api.php` - aggregator route modul

## Dokumentasi

- `docs/ARCHITECTURE.md`
- `docs/FILE_MAPPING.md`
- `docs/TEAM_RESPONSIBILITIES.md`
- `docs/FEATURE_CODE_MAP.md`
- `docs/DEMO_CODE_REFERENCE.md`
- `docs/REFACTORING_REPORT.md`
- `docs/VIEW_STRUCTURE_DOCUMENTATION.md`

## Pengujian

```bash
php artisan test
php artisan route:list --except-vendor
```
