# Arsitektur ArenaHub

Refactoring modular Laravel untuk Sistem Informasi dan Tata Kelola Turnamen Esport Berbasis Web. Checkpoint sebelum refactoring disimpan sebagai Git tag `pre-modular-refactor`.

## 1. Struktur Folder Terbaru

```text
app/
├── Modules/
│   ├── Authentication/
│   │   ├── Controllers/AuthController.php
│   │   └── Models/User.php
│   ├── Participants/
│   │   ├── Controllers/PageController.php
│   │   ├── Requests/StoreRegistrationRequest.php
│   │   ├── Services/RegistrationService.php
│   │   └── Routes/web.php
│   ├── Organizers/
│   │   ├── Controllers/OrganizerController.php
│   │   └── Routes/web.php
│   ├── Admin/
│   │   ├── Controllers/AdminController.php
│   │   └── Routes/web.php
│   ├── Tournaments/
│   │   ├── Controllers/TournamentApiController.php
│   │   ├── Models/Tournament.php
│   │   ├── Resources/TournamentResource.php
│   │   ├── Services/TournamentPackage.php
│   │   └── Routes/{web,api}.php
│   ├── Teams/
│   │   └── Models/Team.php
│   ├── Registrations/
│   │   ├── Models/Registration.php
│   │   ├── Requests/StoreRegistrationRequest.php
│   │   ├── Services/RegistrationService.php
│   │   └── Routes/web.php
│   ├── Payments/
│   │   ├── Models/{EscrowTransaction,Wallet}.php
│   │   ├── Requests/ProcessPaymentRequest.php
│   │   ├── Services/PaymentService.php
│   │   └── Routes/web.php
│   ├── Matches/
│   │   ├── Models/TournamentMatch.php
│   │   ├── Services/{BracketService,MatchService}.php
│   │   └── Routes/web.php
│   ├── Notifications/Models/AppNotification.php
│   └── ActivityLogs/Models/ActivityLog.php
└── Shared/
    ├── Middleware/EnsureRole.php
    └── Helpers/UnicodeSanitizer.php

resources/views/
├── layouts/
├── components/
└── pages/
    ├── public/
    ├── auth/
    ├── peserta/
    ├── organizer/
    └── admin/

routes/
├── web.php            # hanya gabung route module + fallback
└── api.php            # hanya gabung route API module

app/Modules/*/Routes/  # route tiap module
```

## 2. Penjelasan Setiap Module

- `Authentication`: login, signup, logout, auto-login Super Admin, model User.
- `Participants`: halaman publik/participant, dashboard, profil, pengaturan, pendaftaran, pembayaran, jadwal, riwayat.
- `Organizers`: dashboard penyelenggara, pembuatan turnamen, bracket, room, laporan hasil.
- `Admin`: dashboard admin, manajemen user/turnamen, verifikasi, laporan, pengaturan.
- `Tournaments`: data turnamen, daftar/detail turnamen, API turnamen, paket turnamen.
- `Teams`: data tim.
- `Registrations`: pendaftaran turnamen peserta.
- `Payments`: escrow, pembayaran, wallet.
- `Matches`: bracket, room, laporan pemenang, TournamentMatch.
- `Notifications`: notifikasi pengguna.
- `ActivityLogs`: log aktivitas.
- `Shared`: middleware dan helper lintas module.

## 3. Pembagian Tanggung Jawab Role

| Role | Module utama | Halaman/rute |
|---|---|---|
| Peserta (budi.santoso@email.com) | Participants + Registrations + Payments | `/dashboard/peserta`, `/profil`, `/pengaturan`, pendaftaran & pembayaran turnamen |
| Penyelenggara (organizer@arenahub.id) | Organizers + Matches | `/dashboard/penyelenggara`, `/organizer/*` |
| Super Admin (admin@arenahub.id) | Admin | `/dashboard/admin`, `/masuk-superadmin` |

Role dicek oleh `App\Shared\Middleware\EnsureRole` melalui alias `role` di `bootstrap/app.php`.

## 4. Alur Routing → Controller → Service → Model → Database → View

Contoh pendaftaran turnamen:

```text
POST /turnamen/{id}/daftar
  -> app/Modules/Registrations/Routes/web.php
  -> Participant\PageController@simpanPendaftaran
  -> StoreRegistrationRequest (validasi)
  -> RegistrationService::create
  -> Registration model
  -> tabel registrations
  -> redirect detail turnamen
```

Contoh pembayaran:

```text
POST /turnamen/{id}/bayar
  -> app/Modules/Payments/Routes/web.php
  -> Participant\PageController@prosesPembayaran
  -> ProcessPaymentRequest
  -> PaymentService::markPaid
  -> tabel registrations + escrow_transactions + app_notifications
  -> redirect detail turnamen
```

Contoh pembuatan turnamen:

```text
POST /organizer/buat-turnamen
  -> app/Modules/Organizers/Routes/web.php
  -> OrganizerController@simpanTurnamen
  -> TournamentPackage::breakdown
  -> Tournament model
  -> tabel tournaments
  -> view pages/organizer/buat-turnamen & status-pembayaran
```

Contoh API:

```text
GET /api/tournaments
  -> app/Modules/Tournaments/Routes/api.php
  -> TournamentApiController@index
  -> TournamentResource
  -> tabel tournaments
  -> JSON
```

## 5. Daftar Endpoint API

| Method | Endpoint | Controller |
|---|---|---|
| GET | `/api/tournaments` | `TournamentApiController@index` |
| GET | `/api/tournaments/{id}` | `TournamentApiController@show` |

Respons tetap JSON dan kompatibel dengan endpoint lama.

## 6. Hubungan Module dengan ERD

```text
User (Authentication)
  ├─ hasMany Registration (Registrations)
  ├─ hasMany AppNotification (Notifications)
  ├─ hasMany ActivityLog (ActivityLogs)
  └─ hasOne Wallet (Payments)

Tournament (Tournaments)
  ├─ hasMany Team (Teams)
  ├─ hasMany Registration (Registrations)
  ├─ hasMany TournamentMatch (Matches)
  └─ hasMany EscrowTransaction (Payments)

Registration (Registrations)
  ├─ belongsTo Tournament
  ├─ belongsTo User
  └─ belongsTo Team

Team (Teams)
  ├─ belongsTo Tournament
  └─ hasOne Registration

TournamentMatch (Matches)
  ├─ belongsTo Tournament
  ├─ belongsTo Team (team1, team2, winner, loser)
  └─ relasi next_winner_match / next_loser_match

EscrowTransaction (Payments)
  ├─ belongsTo Tournament
  └─ belongsTo Registration
```

## 7. File yang Dipindahkan

Lihat `docs/FILE_MAPPING.md`.

## 8. File yang Diubah

- `bootstrap/app.php`: alias middleware `role` ke `App\Shared\Middleware\EnsureRole`.
- `routes/web.php`, `routes/api.php`: hanya file gabung route module.
- `app/Console/Commands/CleanUnicodeData.php`: import helper baru.
- `database/seeders/*`, `database/factories/UserFactory.php`: import namespace model baru.
- Semua `PageController`, `OrganizerController`, `AdminController`, `AuthController`: import namespace model/service baru.
- View detail turnamen, buat turnamen, turnamen-detail admin: import `TournamentPackage` baru.
- `tests/Feature/ArenaHubRefactorSmokeTest.php`: smoke test refactor.

## 9. Fitur yang Belum Diimplementasikan

- Module `Games` belum memiliki file (tidak ada tabel/model game saat ini).
- Belum ada Policy authorization per model; saat ini memakai middleware role.
- Belum ada Form Request untuk pembuatan turnamen organizer (validasi masih di controller).
- `Notifications` dan `ActivityLogs` belum punya service terpisah.
- Beberapa folder Resource/Policy module masih disiapkan tetapi belum berisi file.

## 10. Hasil Pengujian

Dijalankan pada 17 Desember 2026:

```bash
composer dump-autoload --no-interaction
php artisan route:list --except-vendor
php artisan about
php artisan test
```

Hasil:

- `composer dump-autoload`: OK.
- `php artisan route:list`: 51 route terdaftar tanpa error.
- `php artisan about`: OK, environment local, DB mysql.
- `php artisan test`: 10 passed, 39 assertions.
  - Halaman publik/auth render.
  - Login peserta, organizer, auto-login super admin.
  - Akses dashboard masing-masing role.
  - Participant tidak bisa akses `/dashboard/admin` (403).
  - Pembuatan turnamen oleh organizer tersimpan di DB.
  - Pendaftaran + pembayaran peserta tersimpan ke `registrations` dan `escrow_transactions`.
  - API `/api/tournaments` dan `/api/tournaments/{id}` mengembalikan JSON.
