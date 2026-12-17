# Pemetaan File Refactoring Tahap 2

Checkpoint awal tahap 2: commit `checkpoint sebelum refactoring tahap 2` di branch `refactor-tahap-2`.

## A. File Controller Lama yang Dipecah / Dihapus

| File lama | Isi awal | Pengganti | Status |
|---|---|---|---|
| `app/Modules/Participants/Controllers/PageController.php` | Halaman publik + auth + admin + peserta (~1.129 baris) | `PublicPages/Controllers/*`, `Authentication/Controllers/*`, `Admin/Controllers/*`, `Participants/Controllers/*` | Dihapus |
| `app/Modules/Organizers/Controllers/OrganizerController.php` | Dashboard, turnamen, bracket, match (~345 baris) | `OrganizerDashboardController`, `OrganizerTournamentController`, `OrganizerBracketController`, `OrganizerMatchController`, `OrganizerPackageController` | Dihapus |
| `app/Modules/Admin/Controllers/AdminController.php` | Dashboard, turnamen, user, laporan, verifikasi, pencairan (~299 baris) | `AdminDashboardController`, `AdminTournamentController`, `AdminUserController`, `AdminPayoutController`, `AdminReportController`, `AdminActivityController`, `AdminSettingsController` | Dihapus |
| `app/Modules/Authentication/Controllers/AuthController.php` | Login + register + logout + auto-login Super Admin | Dipecah menjadi `AuthController` (login/logout), `SignUpController`, `DemoSuperAdminController` | Ditulis ulang |
| `app/Modules/Tournaments/Routes/web.php` | Route publik + dua closure data statis besar | `app/Modules/PublicPages/Routes/web.php` + `StaticTournamentCatalogService` | Dihapus |

## B. File Baru Modul PublicPages

| File | Fungsi |
|---|---|
| `app/Modules/PublicPages/Controllers/PublicHomeController.php` | Landing page `/` |
| `app/Modules/PublicPages/Controllers/PublicTournamentController.php` | Daftar, cari, detail turnamen, detail premium slug, spotlight demo |
| `app/Modules/PublicPages/Controllers/PublicPageController.php` | Halaman `/tentang` |
| `app/Modules/PublicPages/Routes/web.php` | Definisi route publik dengan nama route lama |

## C. File Baru Modul Authentication

| File | Fungsi |
|---|---|
| `app/Modules/Authentication/Requests/SignInRequest.php` | Validasi login |
| `app/Modules/Authentication/Requests/SignUpRequest.php` | Validasi registrasi |
| `app/Modules/Authentication/Services/AuthService.php` | Logika login, registrasi, logout, session user, auto-login Super Admin |
| `app/Modules/Authentication/Controllers/SignUpController.php` | Form & proses registrasi |
| `app/Modules/Authentication/Controllers/DemoSuperAdminController.php` | Auto-login Super Admin demo |
| `app/Modules/Authentication/Controllers/AuthController.php` | Login entry, form signin, proses signin, logout |

## D. File Baru Modul Admin

| File | Fungsi |
|---|---|
| `app/Modules/Admin/Controllers/AdminDashboardController.php` | Dashboard admin |
| `app/Modules/Admin/Controllers/AdminTournamentController.php` | Daftar/detail/verifikasi turnamen |
| `app/Modules/Admin/Controllers/AdminUserController.php` | Daftar user |
| `app/Modules/Admin/Controllers/AdminPayoutController.php` | Pencairan hadiah |
| `app/Modules/Admin/Controllers/AdminReportController.php` | Laporan statistik |
| `app/Modules/Admin/Controllers/AdminActivityController.php` | Halaman aktivitas |
| `app/Modules/Admin/Controllers/AdminSettingsController.php` | Halaman pengaturan |
| `app/Modules/Admin/Services/AdminDashboardService.php` | Hitungan escrow, pencairan, komisi, turnamen |
| `app/Modules/Admin/Services/AdminTournamentService.php` | Verifikasi turnamen + escrow + notifikasi |
| `app/Modules/Admin/Services/AdminUserService.php` | Mapping daftar user |
| `app/Modules/Admin/Services/AdminPayoutService.php` | Pencairan hadiah escrow |
| `app/Modules/Admin/Services/AdminReportService.php` | Statistik laporan admin |

## E. File Baru Modul Organizers

| File | Fungsi |
|---|---|
| `app/Modules/Organizers/Controllers/OrganizerDashboardController.php` | Dashboard & turnamen saya |
| `app/Modules/Organizers/Controllers/OrganizerTournamentController.php` | Form buat, simpan, status pembayaran platform, mulai turnamen |
| `app/Modules/Organizers/Controllers/OrganizerBracketController.php` | Tampil & generate bracket |
| `app/Modules/Organizers/Controllers/OrganizerMatchController.php` | Simpan room & lapor pemenang |
| `app/Modules/Organizers/Controllers/OrganizerPackageController.php` | Halaman paket & pilih paket |
| `app/Modules/Organizers/Requests/StoreTournamentRequest.php` | Validasi data turnamen |
| `app/Modules/Organizers/Requests/SubmitTournamentPaymentRequest.php` | Validasi tambahan metode pembayaran platform |
| `app/Modules/Organizers/Requests/UpdateMatchRoomRequest.php` | Validasi room ID/password |
| `app/Modules/Organizers/Requests/ReportWinnerRequest.php` | Validasi winner_id |
| `app/Modules/Organizers/Services/OrganizerDashboardService.php` | Data dashboard penyelenggara |

## F. File Baru Modul Participants

| File | Fungsi |
|---|---|
| `app/Modules/Participants/Controllers/ParticipantDashboardController.php` | Hub dashboard & dashboard peserta & alias ke profil |
| `app/Modules/Participants/Controllers/ParticipantProfileController.php` | Profil & pengaturan |
| `app/Modules/Participants/Controllers/ParticipantTournamentController.php` | Turnamen saya & jadwal |
| `app/Modules/Participants/Controllers/ParticipantRegistrationController.php` | Form & simpan pendaftaran |
| `app/Modules/Participants/Controllers/ParticipantPaymentController.php` | Halaman & proses pembayaran |
| `app/Modules/Participants/Controllers/ParticipantNotificationController.php` | Tandai notifikasi terbaca |
| `app/Modules/Participants/Services/ParticipantDashboardService.php` | Seluruh penyusunan data dashboard peserta |
| `app/Modules/Participants/Services/ParticipantProfileService.php` | Data profil & pengaturan |

## G. File Baru/Diubah Domain

| File | Perubahan |
|---|---|
| `app/Modules/Games/Services/GameCatalog.php` | Baru: katalog game & poster fallback terpusat |
| `app/Modules/Tournaments/Services/TournamentCatalogService.php` | Baru: katalog turnamen publik, filter, detail, rincian hadiah |
| `app/Modules/Tournaments/Services/StaticTournamentCatalogService.php` | Baru: data statis turnamen premium & demo dari closure route lama |
| `app/Modules/Tournaments/Services/TournamentService.php` | Baru: buat turnamen dari penyelenggara + mulai turnamen |
| `app/Modules/Matches/Services/BracketService.php` | Tambah `generateForTournament()` |
| `app/Modules/Matches/Services/MatchService.php` | Pakai `NotificationService` |
| `app/Modules/Payments/Services/PaymentService.php` | Pakai `NotificationService` |
| `app/Modules/Notifications/Services/NotificationService.php` | Baru: query/buat notifikasi terpusat |

## H. Route yang Diubah Kepemilikan Controller

| URL | Name | Controller lama | Controller baru |
|---|---|---|---|
| `/` | `home` | `PageController@home` | `PublicHomeController@home` |
| `/daftar-turnamen`, `/turnamen` | `daftar-turnamen`, `turnamen` | `PageController@daftarTurnamen` | `PublicTournamentController@index` |
| `/cari-turnamen` | `cari-turnamen` | `PageController@cariTurnamen` | `PublicTournamentController@search` |
| `/turnamen/{slug}` | `detail-turnamen.premium` | closure | `PublicTournamentController@premiumShow` |
| `/turnamen/{id}` | `detail-turnamen` | `PageController@detailTurnamen` | `PublicTournamentController@show` |
| `/tentang` | `tentang` | `PageController@tentang` | `PublicPageController@about` |
| `/tournaments/{slug}` | `pages.public.tournaments.show` | closure | `PublicTournamentController@spotlightShow` |
| `/paket-penyelenggara*` | sama | `PageController@paketPenyelenggara`, `pilihPaket` | `OrganizerPackageController@index`, `select` |
| `/dashboard/peserta` | `peserta.dashboard` | closure redirect | `ParticipantDashboardController@dashboardEntry` |
| `/dashboard/peserta/notifikasi/read` | `peserta.notifications.read` | `PageController@markPesertaNotificationsRead` | `ParticipantNotificationController@markRead` |
| `/turnamen/{id}/daftar` | `pendaftaran*` | `PageController@pendaftaran`, `simpanPendaftaran` | `ParticipantRegistrationController@create`, `store` |
| `/turnamen/{id}/bayar` | `pembayaran*` | `PageController@pembayaran`, `prosesPembayaran` | `ParticipantPaymentController@show`, `process` |
| `/dashboard/admin*` | `admin.*` | `AdminController@*` | Controller admin hasil pemecahan |
| `/dashboard/penyelenggara`, `/organizer/*` | `penyelenggara.*`, `organizer.*` | `OrganizerController@*` | Controller organizer hasil pemecahan |
| `/signin`, `/signup`, `/logout`, `/masuk-superadmin`, `/login` | sama | `AuthController` / `PageController` awal | `AuthController`, `SignUpController`, `DemoSuperAdminController` |
| `/api/tournaments*` | sama | `TournamentApiController` | Tidak berubah |

## I. File Dihapus karena Temporary/Tidak Digunakan

| File | Alasan |
|---|---|
| `_tmp_list.php` | Script temporary, masih memakai namespace lama `App\Models\Tournament`, tidak direferensikan. |
| `_tmp_roles.php` | Script cek role sementara, tidak dipakai aplikasi. |
| `_tmp_search.php` | Script pencarian database sementara. |
| `_tmp_tinker.php` | Script cek role via tinker sementara. |
| `dbcheck.php` | Script debug user sementara di root project. |
| `role` | File sisa output error perintah artisan, bukan kode aplikasi. |
| Folder kosong di `app/Models`, `app/Support`, `app/Http/Middleware`, dan folder kosong modul yang tidak terpakai | Tidak berisi file dan tidak diperlukan autoload/framework. |

## J. File yang Tidak Dipindahkan

- Semua model domain tetap di modulnya masing-masing (tidak digandakan per role).
- View telah direstrukturisasi pada tahap 3 ke `resources/views/{superadmin,organizer,participant,public,auth}` dan komponen ke subfolder `components/*`; pemetaan lengkap ada di `docs/VIEW_STRUCTURE_DOCUMENTATION.md`.
- `EnsureRole` tetap di `app/Shared/Middleware`.
- `TournamentPackage` tetap di `app/Modules/Tournaments/Services`.
- Migration, seeder, factory, `.env`, dan data database tidak dihapus.

## K. File Diubah Lain

- `routes/web.php`: aggregator route modul (`PublicPages` menggantikan `Tournaments` web).
- `app/Modules/*/Routes/web.php`: route disesuaikan ke controller baru; nama/URL/method lama dipertahankan.
- `app/Modules/Matches/Routes/web.php`: memakai `OrganizerMatchController`.
- `tests/Feature/RefactorTahap2SmokeTest.php`: pengujian regresi baru.
- `README.md`: struktur project diperbarui.
