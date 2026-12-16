# Arsitektur ArenaHub

Dokumen ini menjelaskan arsitektur hasil refactoring tahap 2: pemisahan role Admin, Penyelenggara, dan Peserta, modularisasi domain bisnis, serta pemisahan controller/service/request.

Checkpoint sebelum refactoring tahap 2: branch `refactor-tahap-2`, commit `checkpoint sebelum refactoring tahap 2`. Checkpoint refactoring tahap 1 tetap tersedia lewat tag `pre-modular-refactor`.

## 1. Struktur Folder

```text
app/
├── Console/Commands/CleanUnicodeData.php
├── Http/Controllers/Controller.php
├── Modules/
│   ├── ActivityLogs/Models/ActivityLog.php
│   ├── Admin/                       # Modul role Admin
│   │   ├── Controllers/
│   │   │   ├── AdminDashboardController.php
│   │   │   ├── AdminTournamentController.php
│   │   │   ├── AdminUserController.php
│   │   │   ├── AdminPayoutController.php
│   │   │   ├── AdminReportController.php
│   │   │   ├── AdminActivityController.php
│   │   │   └── AdminSettingsController.php
│   │   ├── Services/
│   │   │   ├── AdminDashboardService.php
│   │   │   ├── AdminTournamentService.php
│   │   │   ├── AdminUserService.php
│   │   │   ├── AdminPayoutService.php
│   │   │   └── AdminReportService.php
│   │   └── Routes/web.php
│   ├── Authentication/              # Login, register, logout, user
│   │   ├── Controllers/{AuthController,SignUpController,DemoSuperAdminController}.php
│   │   ├── Models/User.php
│   │   ├── Requests/{SignInRequest,SignUpRequest}.php
│   │   ├── Services/AuthService.php
│   │   └── Routes/web.php
│   ├── Games/Services/GameCatalog.php
│   ├── Matches/                     # Domain pertandingan & bracket
│   │   ├── Models/TournamentMatch.php
│   │   ├── Services/{BracketService,MatchService}.php
│   │   └── Routes/web.php
│   ├── Notifications/
│   │   ├── Models/AppNotification.php
│   │   └── Services/NotificationService.php
│   ├── Organizers/                  # Modul role Penyelenggara
│   │   ├── Controllers/
│   │   │   ├── OrganizerDashboardController.php
│   │   │   ├── OrganizerTournamentController.php
│   │   │   ├── OrganizerBracketController.php
│   │   │   ├── OrganizerMatchController.php
│   │   │   └── OrganizerPackageController.php
│   │   ├── Requests/
│   │   │   ├── StoreTournamentRequest.php
│   │   │   ├── SubmitTournamentPaymentRequest.php
│   │   │   ├── UpdateMatchRoomRequest.php
│   │   │   └── ReportWinnerRequest.php
│   │   └── Routes/web.php
│   ├── Participants/                # Modul role Peserta
│   │   ├── Controllers/
│   │   │   ├── ParticipantDashboardController.php
│   │   │   ├── ParticipantProfileController.php
│   │   │   ├── ParticipantTournamentController.php
│   │   │   ├── ParticipantRegistrationController.php
│   │   │   ├── ParticipantPaymentController.php
│   │   │   └── ParticipantNotificationController.php
│   │   ├── Services/
│   │   │   ├── ParticipantDashboardService.php
│   │   │   └── ParticipantProfileService.php
│   │   └── Routes/web.php
│   ├── Payments/                    # Domain pembayaran & escrow
│   │   ├── Models/{Wallet,EscrowTransaction}.php
│   │   ├── Requests/ProcessPaymentRequest.php
│   │   ├── Services/PaymentService.php
│   │   └── Routes/web.php
│   ├── PublicPages/                 # Halaman publik (bukan area role)
│   │   ├── Controllers/
│   │   │   ├── PublicHomeController.php
│   │   │   ├── PublicTournamentController.php
│   │   │   └── PublicPageController.php
│   │   └── Routes/web.php
│   ├── Registrations/               # Domain pendaftaran turnamen
│   │   ├── Models/Registration.php
│   │   ├── Requests/StoreRegistrationRequest.php
│   │   ├── Services/RegistrationService.php
│   │   └── Routes/web.php
│   ├── Teams/Models/Team.php
│   └── Tournaments/                 # Domain turnamen & API
│       ├── Controllers/TournamentApiController.php
│       ├── Models/Tournament.php
│       ├── Resources/TournamentResource.php
│       ├── Services/
│       │   ├── TournamentCatalogService.php
│       │   ├── StaticTournamentCatalogService.php
│       │   ├── TournamentPackage.php
│       │   └── TournamentService.php
│       └── Routes/api.php
└── Shared/
    ├── Helpers/UnicodeSanitizer.php
    └── Middleware/EnsureRole.php

resources/views/
├── layouts/{app,admin,admin-panel}.blade.php
├── components/                      # Komponen Blade publik/dashboard
└── pages/
    ├── public/                      # Landing, daftar/cari/detail turnamen, tentang, paket, 404
    │   └── tournaments/{index,show}.blade.php
    ├── auth/{signin,signup}.blade.php
    ├── peserta/                     # Dashboard, profil, pengaturan, pendaftaran, pembayaran, jadwal
    ├── organizer/                   # Dashboard, buat turnamen, status pembayaran, bracket, turnamen saya
    └── admin/                       # Dashboard, turnamen, user, aktivitas, laporan, pengaturan

routes/
├── web.php                          # Aggregator route modul + fallback 404
└── api.php                          # Aggregator route API modul
```

## 2. Tanggung Jawab Modul

| Modul | Tanggung jawab |
|---|---|
| `Admin` | Dashboard admin, verifikasi turnamen, manajemen user, pencairan hadiah, laporan, aktivitas, pengaturan. |
| `Organizers` | Dashboard penyelenggara, pembuatan turnamen, pengajuan pembayaran platform, bracket, room, laporan pemenang, halaman paket. |
| `Participants` | Dashboard peserta, profil, pengaturan, daftar turnamen saya, jadwal, form pendaftaran & pembayaran dari sisi peserta, notifikasi. |
| `PublicPages` | Landing page, daftar/cari/detail turnamen publik, halaman tentang. |
| `Authentication` | Login, register, logout, auto-login demo Super Admin, model User. |
| `Tournaments` | Model Tournament, API turnamen, katalog turnamen publik, data statis premium/demo, paket hadiah, logika buat/mulai turnamen. |
| `Registrations` | Model Registration, validasi & service pendaftaran turnamen. |
| `Payments` | Model Wallet & EscrowTransaction, request & service pembayaran/escrow. |
| `Matches` | Model TournamentMatch, BracketService, MatchService, route aksi organizer terhadap match. |
| `Teams` | Model Team. |
| `Notifications` | Model AppNotification dan NotificationService. |
| `ActivityLogs` | Model ActivityLog. |
| `Games` | Katalog game terpusat (`GameCatalog`). |
| `Shared` | Middleware lintas role (`EnsureRole`) dan helper lintas modul (`UnicodeSanitizer`). |

## 3. Pemisahan Role

| Role | Modul controller | Middleware | Halaman utama |
|---|---|---|---|
| Super Admin | `Admin` | `role:super_admin,SUPER_ADMIN,admin` | `/dashboard/admin*` |
| Penyelenggara | `Organizers` | `role:organizer` | `/dashboard/penyelenggara`, `/organizer/*` |
| Peserta | `Participants` | `role:peserta,organizer` untuk aksi peserta | `/dashboard`, `/profil`, `/pengaturan`, `/turnamen-saya`, `/jadwal`, `/turnamen/{id}/daftar`, `/turnamen/{id}/bayar`, `/dashboard/peserta` |
| Publik | `PublicPages`, `OrganizerPackageController` | tanpa role | `/`, `/daftar-turnamen`, `/turnamen`, `/cari-turnamen`, `/tentang`, `/paket-penyelenggara`, `/turnamen/{id}`, `/turnamen/{slug}`, `/tournaments/{slug}` |

Catatan:
- `EnsureRole` tetap di `app/Shared/Middleware/EnsureRole.php` karena dipakai lintas role dan didaftarkan sebagai alias `role` di `bootstrap/app.php`.
- Tidak ada middleware role khusus per modul yang dibuat karena `EnsureRole` sudah menangani semua pengecekan role tanpa mengubah perilaku lama.
- Akun demo tidak diubah: `admin@arenahub.id` (Super Admin), `organizer@arenahub.id` (Penyelenggara), `budi.santoso@email.com` (Peserta dengan role ganda demo).

## 4. Pola Alur

```text
Route modul -> Controller role -> FormRequest (validasi)
            -> Service domain -> Model -> Database
            -> Blade view / redirect
```

Contoh:
- Role `Participants` memanggil `RegistrationService` (domain `Registrations`) dan `PaymentService` (domain `Payments`).
- Role `Organizers` memanggil `TournamentService` (domain `Tournaments`), `BracketService`, dan `MatchService` (domain `Matches`).
- Role `Admin` memanggil service khusus admin yang memakai model/domain terkait.
- Halaman publik memanggil `TournamentCatalogService` dan `StaticTournamentCatalogService` tanpa mencampur logika role.

## 5. Route dan API

- `routes/web.php` hanya memanggil file route tiap modul berurutan: `PublicPages`, `Authentication`, `Participants`, `Registrations`, `Payments`, `Admin`, `Organizers`, `Matches`, lalu fallback 404.
- `routes/api.php` memanggil `app/Modules/Tournaments/Routes/api.php`.
- Nama route, URL, dan method HTTP lama dipertahankan. Tidak ada route duplikat.
- Endpoint API tetap:
  - `GET /api/tournaments` -> `TournamentApiController@index`
  - `GET /api/tournaments/{id}` -> `TournamentApiController@show`

## 6. Frontend

- Struktur view sudah terpisah per role (`pages/admin`, `pages/organizer`, `pages/peserta`, `pages/public`, `pages/auth`).
- Tidak ada file Blade yang dipindahkan pada tahap 2 sehingga seluruh `@extends`, `@include`, komponen `<x-...>`, dan `view()` tetap kompatibel.
- Desain UI/UX tidak diubah. Tailwind tetap dimuat lewat CDN di layout.
