# Dokumentasi Struktur View ArenaHub

Dokumen ini mencatat restrukturisasi file Blade pada tahap 3. Fokus perubahan hanya pada lokasi dan nama file View, referensi `view()`, `@extends`, dan komponen Blade. URL, route name, middleware, database query, API, logika bisnis, dan desain UI tidak diubah.

Checkpoint sebelum restrukturisasi view: Git tag `pre-view-refactor` (commit `a986a45`). Pekerjaan dilakukan di branch `refactor-view-structure`.

## 1. Struktur Folder Sebelum Perubahan

```text
resources/views/
├── layouts/
│   ├── app.blade.php
│   ├── admin.blade.php              # tidak direferensikan (legacy)
│   └── admin-panel.blade.php        # dipakai halaman admin
├── components/
│   ├── cta.blade.php
│   ├── dashboard-nav.blade.php      # tidak direferensikan
│   ├── escrow-card.blade.php        # tidak direferensikan
│   ├── feature-grid.blade.php
│   ├── footer.blade.php
│   ├── grid-card.blade.php
│   ├── hero.blade.php
│   ├── navbar.blade.php
│   ├── poster-card.blade.php
│   ├── stat-cards.blade.php         # tidak direferensikan
│   ├── status-badge.blade.php
│   └── tournament-card.blade.php
└── pages/
    ├── admin/
    │   ├── activity.blade.php
    │   ├── dashboard.blade.php
    │   ├── laporan.blade.php
    │   ├── pengaturan.blade.php
    │   ├── tournaments.blade.php
    │   ├── turnamen-detail.blade.php
    │   └── users.blade.php
    ├── auth/
    │   ├── signin.blade.php
    │   └── signup.blade.php
    ├── organizer/
    │   ├── bracket.blade.php
    │   ├── buat-turnamen.blade.php
    │   ├── dashboard.blade.php
    │   ├── status-pembayaran.blade.php
    │   └── turnamen-saya.blade.php
    ├── peserta/
    │   ├── dashboard-hub.blade.php
    │   ├── dashboard-user.blade.php # tidak direferensikan
    │   ├── dashboard.blade.php
    │   ├── jadwal.blade.php
    │   ├── pembayaran.blade.php
    │   ├── pendaftaran.blade.php
    │   ├── pengaturan.blade.php
    │   ├── profil.blade.php
    │   └── turnamen-saya.blade.php
    └── public/
        ├── 404.blade.php
        ├── cari-turnamen.blade.php
        ├── detail-turnamen.blade.php
        ├── home.blade.php
        ├── paket-penyelenggara.blade.php
        ├── tentang.blade.php
        └── tournaments/
            ├── index.blade.php
            └── show.blade.php
```

## 2. Struktur Folder Sesudah Perubahan

```text
resources/views/
├── layouts/
│   ├── app.blade.php                 # layout publik, auth, peserta, penyelenggara
│   ├── admin.blade.php               # layout panel Super Admin (dulu admin-panel)
│   └── admin-legacy.blade.php        # layout lama yang tidak dipakai, dipertahankan
├── components/
│   ├── navigation/
│   │   ├── navbar.blade.php
│   │   ├── footer.blade.php
│   │   └── dashboard-nav.blade.php   # belum direferensikan
│   ├── cards/
│   │   ├── poster-card.blade.php
│   │   ├── grid-card.blade.php
│   │   ├── tournament-card.blade.php
│   │   ├── stat-cards.blade.php      # belum direferensikan
│   │   └── escrow-card.blade.php     # belum direferensikan
│   ├── sections/
│   │   ├── hero.blade.php
│   │   ├── feature-grid.blade.php
│   │   └── cta.blade.php
│   └── ui/
│       └── status-badge.blade.php
├── superadmin/
│   ├── dashboard/index.blade.php
│   ├── tournaments/
│   │   ├── index.blade.php
│   │   └── show.blade.php
│   ├── users/index.blade.php
│   ├── activities/index.blade.php
│   ├── reports/index.blade.php
│   └── settings/index.blade.php
├── organizer/
│   ├── dashboard/index.blade.php
│   ├── tournaments/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   └── payment-status.blade.php
│   └── brackets/show.blade.php
├── participant/
│   ├── dashboard/
│   │   ├── index.blade.php
│   │   ├── hub.blade.php
│   │   └── user-legacy.blade.php     # view lama, tidak direferensikan
│   ├── profile/index.blade.php
│   ├── settings/index.blade.php
│   ├── tournaments/
│   │   ├── index.blade.php
│   │   └── schedule.blade.php
│   ├── registrations/create.blade.php
│   └── payments/create.blade.php
├── public/
│   ├── home/index.blade.php
│   ├── tournaments/
│   │   ├── index.blade.php
│   │   ├── search.blade.php
│   │   ├── show.blade.php
│   │   └── spotlight.blade.php
│   ├── about/index.blade.php
│   ├── organizer-packages/index.blade.php
│   └── errors/404.blade.php
└── auth/
    ├── login.blade.php
    └── register.blade.php
```

Catatan: folder domain yang belum memiliki implementasi view (mis. `organizer/participants`, `organizer/teams`, `organizer/finance`, `superadmin/payouts`, `participant/teams`) tidak dibuat kosong. Fitur payout admin saat ini berada di dashboard dan aksi POST, bukan halaman terpisah.

## 3. Tabel Pemetaan File Lama ke File Baru

| File Lama | File Baru | Fungsi | Role |
|---|---|---|---|
| `resources/views/layouts/app.blade.php` | `resources/views/layouts/app.blade.php` | Layout utama publik, auth, peserta, penyelenggara | Publik, Peserta, Penyelenggara |
| `resources/views/layouts/admin-panel.blade.php` | `resources/views/layouts/admin.blade.php` | Layout panel admin dengan sidebar dan topbar | Super Admin |
| `resources/views/layouts/admin.blade.php` | `resources/views/layouts/admin-legacy.blade.php` | Layout admin lama yang tidak dipakai; dipertahankan | - |
| `resources/views/components/navbar.blade.php` | `resources/views/components/navigation/navbar.blade.php` | Navbar publik dan menu profil/notifikasi | Publik, Peserta, Penyelenggara |
| `resources/views/components/footer.blade.php` | `resources/views/components/navigation/footer.blade.php` | Footer halaman publik | Publik |
| `resources/views/components/dashboard-nav.blade.php` | `resources/views/components/navigation/dashboard-nav.blade.php` | Navigasi cepat dashboard (belum direferensikan) | Peserta/Penyelenggara |
| `resources/views/components/poster-card.blade.php` | `resources/views/components/cards/poster-card.blade.php` | Kartu poster turnamen | Publik |
| `resources/views/components/grid-card.blade.php` | `resources/views/components/cards/grid-card.blade.php` | Kartu daftar turnamen horizontal | Publik |
| `resources/views/components/tournament-card.blade.php` | `resources/views/components/cards/tournament-card.blade.php` | Kartu hasil pencarian turnamen | Publik |
| `resources/views/components/stat-cards.blade.php` | `resources/views/components/cards/stat-cards.blade.php` | Kartu statistik (belum direferensikan) | Publik |
| `resources/views/components/escrow-card.blade.php` | `resources/views/components/cards/escrow-card.blade.php` | Kartu info escrow (belum direferensikan) | Publik |
| `resources/views/components/hero.blade.php` | `resources/views/components/sections/hero.blade.php` | Hero section landing page | Publik |
| `resources/views/components/feature-grid.blade.php` | `resources/views/components/sections/feature-grid.blade.php` | Grid fitur unggulan landing page | Publik |
| `resources/views/components/cta.blade.php` | `resources/views/components/sections/cta.blade.php` | CTA ajakan gelar turnamen | Publik |
| `resources/views/components/status-badge.blade.php` | `resources/views/components/ui/status-badge.blade.php` | Badge status turnamen | Publik, Penyelenggara |
| `resources/views/pages/admin/dashboard.blade.php` | `resources/views/superadmin/dashboard/index.blade.php` | Dashboard Super Admin | Super Admin |
| `resources/views/pages/admin/tournaments.blade.php` | `resources/views/superadmin/tournaments/index.blade.php` | Daftar/kelola turnamen admin | Super Admin |
| `resources/views/pages/admin/turnamen-detail.blade.php` | `resources/views/superadmin/tournaments/show.blade.php` | Detail turnamen dan verifikasi admin | Super Admin |
| `resources/views/pages/admin/users.blade.php` | `resources/views/superadmin/users/index.blade.php` | Kelola user | Super Admin |
| `resources/views/pages/admin/activity.blade.php` | `resources/views/superadmin/activities/index.blade.php` | Aktivitas/audit trail | Super Admin |
| `resources/views/pages/admin/laporan.blade.php` | `resources/views/superadmin/reports/index.blade.php` | Laporan statistik | Super Admin |
| `resources/views/pages/admin/pengaturan.blade.php` | `resources/views/superadmin/settings/index.blade.php` | Pengaturan admin | Super Admin |
| `resources/views/pages/organizer/dashboard.blade.php` | `resources/views/organizer/dashboard/index.blade.php` | Dashboard penyelenggara | Penyelenggara |
| `resources/views/pages/organizer/turnamen-saya.blade.php` | `resources/views/organizer/tournaments/index.blade.php` | Daftar turnamen penyelenggara | Penyelenggara |
| `resources/views/pages/organizer/buat-turnamen.blade.php` | `resources/views/organizer/tournaments/create.blade.php` | Form buat turnamen | Penyelenggara |
| `resources/views/pages/organizer/status-pembayaran.blade.php` | `resources/views/organizer/tournaments/payment-status.blade.php` | Status pembayaran biaya platform | Penyelenggara |
| `resources/views/pages/organizer/bracket.blade.php` | `resources/views/organizer/brackets/show.blade.php` | Bracket dan aksi pertandingan | Penyelenggara |
| `resources/views/pages/peserta/dashboard.blade.php` | `resources/views/participant/dashboard/index.blade.php` | Dashboard peserta (data turnamen, bracket, notifikasi) | Peserta |
| `resources/views/pages/peserta/dashboard-hub.blade.php` | `resources/views/participant/dashboard/hub.blade.php` | Hub dashboard pengguna login | Peserta/Penyelenggara |
| `resources/views/pages/peserta/dashboard-user.blade.php` | `resources/views/participant/dashboard/user-legacy.blade.php` | View dashboard lama, tidak direferensikan | - |
| `resources/views/pages/peserta/profil.blade.php` | `resources/views/participant/profile/index.blade.php` | Profil peserta | Peserta |
| `resources/views/pages/peserta/pengaturan.blade.php` | `resources/views/participant/settings/index.blade.php` | Pengaturan dan bantuan | Peserta |
| `resources/views/pages/peserta/turnamen-saya.blade.php` | `resources/views/participant/tournaments/index.blade.php` | Daftar turnamen yang diikuti | Peserta |
| `resources/views/pages/peserta/jadwal.blade.php` | `resources/views/participant/tournaments/schedule.blade.php` | Jadwal turnamen | Peserta |
| `resources/views/pages/peserta/pendaftaran.blade.php` | `resources/views/participant/registrations/create.blade.php` | Form pendaftaran turnamen | Peserta |
| `resources/views/pages/peserta/pembayaran.blade.php` | `resources/views/participant/payments/create.blade.php` | Form pembayaran pendaftaran | Peserta |
| `resources/views/pages/public/home.blade.php` | `resources/views/public/home/index.blade.php` | Landing page | Publik |
| `resources/views/pages/public/tournaments/index.blade.php` | `resources/views/public/tournaments/index.blade.php` | Daftar turnamen publik | Publik |
| `resources/views/pages/public/cari-turnamen.blade.php` | `resources/views/public/tournaments/search.blade.php` | Pencarian/filter turnamen | Publik |
| `resources/views/pages/public/detail-turnamen.blade.php` | `resources/views/public/tournaments/show.blade.php` | Detail turnamen database & premium | Publik |
| `resources/views/pages/public/tournaments/show.blade.php` | `resources/views/public/tournaments/spotlight.blade.php` | Detail placeholder demo/promosi | Publik |
| `resources/views/pages/public/tentang.blade.php` | `resources/views/public/about/index.blade.php` | Halaman tentang ArenaHub | Publik |
| `resources/views/pages/public/paket-penyelenggara.blade.php` | `resources/views/public/organizer-packages/index.blade.php` | Halaman paket penyelenggara | Publik/Penyelenggara |
| `resources/views/pages/public/404.blade.php` | `resources/views/public/errors/404.blade.php` | Halaman 404 | Publik |
| `resources/views/pages/auth/signin.blade.php` | `resources/views/auth/login.blade.php` | Halaman login | Tamu/Publik |
| `resources/views/pages/auth/signup.blade.php` | `resources/views/auth/register.blade.php` | Halaman registrasi | Tamu/Publik |

## 4. Daftar View, Controller, dan Route

| View | Role | Controller | Route (name & URL) |
|---|---|---|---|
| `superadmin/dashboard/index.blade.php` | Super Admin | `AdminDashboardController@index` | `admin.dashboard` — `GET /dashboard/admin` |
| `superadmin/tournaments/index.blade.php` | Super Admin | `AdminTournamentController@index` | `admin.tournaments` — `GET /dashboard/admin/turnamen` |
| `superadmin/tournaments/show.blade.php` | Super Admin | `AdminTournamentController@show` | `admin.turnamen-detail` — `GET /dashboard/admin/turnamen/{id}` |
| `superadmin/users/index.blade.php` | Super Admin | `AdminUserController@index` | `admin.users` — `GET /dashboard/admin/user` |
| `superadmin/activities/index.blade.php` | Super Admin | `AdminActivityController@index` | `admin.activity` — `GET /dashboard/admin/aktivitas` |
| `superadmin/reports/index.blade.php` | Super Admin | `AdminReportController@index` | `admin.laporan` — `GET /dashboard/admin/laporan` |
| `superadmin/settings/index.blade.php` | Super Admin | `AdminSettingsController@index` | `admin.settings` — `GET /dashboard/admin/pengaturan` |
| `organizer/dashboard/index.blade.php` | Penyelenggara | `OrganizerDashboardController@dashboard` | `penyelenggara.dashboard` — `GET /dashboard/penyelenggara`; `organizer.dashboard` — `GET /organizer/dashboard` |
| `organizer/tournaments/index.blade.php` | Penyelenggara | `OrganizerDashboardController@turnamenSaya` | `organizer.turnamen-saya` — `GET /organizer/turnamen-saya` |
| `organizer/tournaments/create.blade.php` | Penyelenggara | `OrganizerTournamentController@create` | `organizer.buat-turnamen` — `GET /organizer/buat-turnamen` |
| `organizer/tournaments/payment-status.blade.php` | Penyelenggara | `OrganizerTournamentController@statusPembayaran` | `organizer.status-pembayaran` — `POST /organizer/status-pembayaran` |
| `organizer/brackets/show.blade.php` | Penyelenggara | `OrganizerBracketController@show` | `organizer.bracket` — `GET /organizer/turnamen/{id}/bracket` |
| `participant/dashboard/hub.blade.php` | Peserta/Penyelenggara | `ParticipantDashboardController@dashboardUser` | `dashboard` — `GET /dashboard` |
| `participant/dashboard/index.blade.php` | Peserta | `ParticipantDashboardController@dashboardPeserta` | Belum ada route aktif; `/dashboard/peserta` saat ini diarahkan ke profil |
| `participant/profile/index.blade.php` | Peserta | `ParticipantProfileController@profil` | `profil` — `GET /profil` |
| `participant/settings/index.blade.php` | Peserta | `ParticipantProfileController@pengaturanBantuan` | `peserta.pengaturan` — `GET /pengaturan` |
| `participant/tournaments/index.blade.php` | Peserta | `ParticipantTournamentController@turnamenSaya` | `turnamen-saya` — `GET /turnamen-saya` |
| `participant/tournaments/schedule.blade.php` | Peserta | `ParticipantTournamentController@jadwal` | `jadwal` — `GET /jadwal` |
| `participant/registrations/create.blade.php` | Peserta | `ParticipantRegistrationController@create` | `pendaftaran` — `GET /turnamen/{id}/daftar` |
| `participant/payments/create.blade.php` | Peserta | `ParticipantPaymentController@show` | `pembayaran` — `GET /turnamen/{id}/bayar` |
| `public/home/index.blade.php` | Publik | `PublicHomeController@home` | `home` — `GET /` |
| `public/tournaments/index.blade.php` | Publik | `PublicTournamentController@index` | `daftar-turnamen` — `GET /daftar-turnamen`; `turnamen` — `GET /turnamen` |
| `public/tournaments/search.blade.php` | Publik | `PublicTournamentController@search` | `cari-turnamen` — `GET /cari-turnamen` |
| `public/tournaments/show.blade.php` | Publik | `PublicTournamentController@show`, `@premiumShow` | `detail-turnamen` — `GET /turnamen/{id}`; `detail-turnamen.premium` — `GET /turnamen/{slug}` |
| `public/tournaments/spotlight.blade.php` | Publik | `PublicTournamentController@spotlightShow` | `pages.public.tournaments.show` — `GET /tournaments/{slug}` |
| `public/about/index.blade.php` | Publik | `PublicPageController@about` | `tentang` — `GET /tentang` |
| `public/organizer-packages/index.blade.php` | Publik/Penyelenggara | `OrganizerPackageController@index` | `paket-penyelenggara` — `GET /paket-penyelenggara` |
| `public/errors/404.blade.php` | Publik | Fallback route | `routes/web.php` fallback |
| `auth/login.blade.php` | Tamu | `AuthController@loginEntry`, `@signInForm` | `login` — `GET /login`; `signin` — `GET /signin` |
| `auth/register.blade.php` | Tamu | `SignUpController@signUpForm` | `signup` — `GET /signup` |

Aksi POST (logout, simpan pendaftaran, proses pembayaran, verifikasi, payout, bracket, room, winner, notifikasi) tidak memiliki view tersendiri dan tetap berupa redirect/JSON.

## 5. Hubungan Antar-View

- `layouts/app.blade.php` memakai `<x-navigation.navbar />` dan `<x-navigation.footer />`.
- View publik, auth, peserta, dan penyelenggara memakai `@extends('layouts.app')`.
- View `superadmin/tournaments/*`, `users/index`, `activities/index`, `reports/index`, dan `settings/index` memakai `@extends('layouts.admin')`.
- `superadmin/dashboard/index.blade.php` adalah halaman HTML mandiri (tidak memakai layout) sesuai desain awalnya; tetap dipertahankan agar UI tidak berubah.
- `public/home/index.blade.php` memakai komponen:
  - `<x-sections.hero>`
  - `<x-cards.poster-card>`
  - `<x-cards.grid-card>`
  - `<x-sections.feature-grid>`
  - `<x-sections.cta>`
- `public/tournaments/search.blade.php` memakai `<x-cards.tournament-card>`.
- `public/tournaments/index.blade.php` dan `organizer/brackets/show.blade.php` memakai `<x-ui.status-badge>`.
- Tidak ada `@include`/partial terpisah yang aktif saat ini; modal dan interaksi berada langsung di view terkait dengan Alpine.js/JavaScript.
- `layouts/admin-legacy.blade.php` dan komponen yang belum direferensikan tidak dihubungkan ke view aktif.

## 6. File yang Tidak Diubah / Dipertahankan

| File | Alasan |
|---|---|
| `resources/views/layouts/app.blade.php` | Lokasi sudah benar; hanya tag komponen navbar/footer disesuaikan ke namespace folder baru. |
| `resources/views/layouts/admin.blade.php` | Sekarang berisi layout aktif yang sebelumnya bernama `admin-panel.blade.php`; desain tidak diubah. |
| `resources/views/layouts/admin-legacy.blade.php` | Layout lama tidak direferensikan. Tidak dihapus sesuai instruksi agar file tidak jelas tidak langsung dihapus. |
| `resources/views/participant/dashboard/user-legacy.blade.php` | View lama tidak direferensikan; dipertahankan dan dilaporkan. |
| `resources/views/participant/dashboard/index.blade.php` | Isi dipertahankan; saat ini hanya dipanggil method controller yang belum memiliki route aktif. |
| `resources/views/components/navigation/dashboard-nav.blade.php` | Belum direferensikan; dipindahkan sesuai kelompok navigasi dan dipertahankan. |
| `resources/views/components/cards/stat-cards.blade.php` | Belum direferensikan; dipertahankan. |
| `resources/views/components/cards/escrow-card.blade.php` | Belum direferensikan; dipertahankan. |
| Semua file di `storage/framework/views/` | File Blade terkompilasi (hash). Tidak di-rename, tidak dipindahkan, tidak diedit manual. Cache dibersihkan hanya melalui `php artisan view:clear`. |
| Seluruh isi desain, warna, teks, JavaScript, CSS, dan struktur HTML view | Tidak diubah; hanya path/nama file dan referensi komponen/extends yang diperbarui. |

## 7. Referensi yang Diperbarui

- Semua `view()` di controller modul: `PublicPages`, `Authentication`, `Participants`, `Organizers`, `Admin`.
- Fallback 404 di `routes/web.php`.
- `@extends('layouts.admin-panel')` → `@extends('layouts.admin')` pada 6 view superadmin yang memakai layout.
- Tag komponen Blade:
  - `<x-navbar>` → `<x-navigation.navbar>`
  - `<x-footer>` → `<x-navigation.footer>`
  - `<x-hero>` → `<x-sections.hero>`
  - `<x-feature-grid>` → `<x-sections.feature-grid>`
  - `<x-cta>` → `<x-sections.cta>`
  - `<x-poster-card>` → `<x-cards.poster-card>`
  - `<x-grid-card>` → `<x-cards.grid-card>`
  - `<x-tournament-card>` → `<x-cards.tournament-card>`
  - `<x-status-badge>` → `<x-ui.status-badge>`
- Nama route `pages.public.tournaments.show` tidak diubah karena itu nama route, bukan path view.

## 8. Hasil Pengujian

Perintah yang dijalankan:

```bash
php artisan view:clear
php artisan view:cache
php artisan view:clear
php artisan route:list --except-vendor
php artisan test
php -l (seluruh file PHP di app/)
```

Hasil:
- `php artisan view:clear`: berhasil.
- `php artisan view:cache`: seluruh Blade berhasil dikompilasi; setelah itu cache dibersihkan lagi dengan `view:clear`.
- `php artisan route:list --except-vendor`: 51 route, URL/method/name tidak berubah.
- `php -l`: tidak ada parse error/fatal error.
- `php artisan test`: **16 passed (102 assertions)**, termasuk seluruh halaman publik, auth, peserta, penyelenggara, admin, proteksi role, bracket, room, laporan pemenang, verifikasi, dan pencairan.
- HTTP check via `php artisan serve` port sementara: `200` untuk `/`, `/daftar-turnamen`, `/cari-turnamen`, `/tentang`, `/paket-penyelenggara`, `/signin`, `/signup`, `/api/tournaments`.
- Tidak ada referensi lama `pages.*` atau `layouts.admin-panel` yang tersisa di `app/`, `routes/`, atau `resources/views/` (yang tersisa hanya di file compiled cache `storage/framework/views` sebelum dibersihkan).
