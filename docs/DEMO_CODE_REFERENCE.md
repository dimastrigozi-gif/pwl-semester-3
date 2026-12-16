# Referensi Kode untuk Demo Presentasi

Dokumen ini membantu memilih file yang perlu dibuka saat presentasi tiap fitur.

## 1. Arsitektur Modular

Buka:
1. `docs/ARCHITECTURE.md` — gambaran struktur dan pembagian modul.
2. `routes/web.php` — aggregator route tiap modul.
3. `app/Shared/Middleware/EnsureRole.php` — pengecekan role lintas area.
4. `bootstrap/app.php` — registrasi alias middleware `role`.

Poin presentasi:
- Route hanya berisi definisi endpoint; logika ada di controller/service.
- Modul role: `Admin`, `Organizers`, `Participants`.
- Modul domain: `Tournaments`, `Registrations`, `Payments`, `Matches`, `Notifications`, `ActivityLogs`, `Teams`, `Games`.
- Model dan service domain tidak digandakan per role.

## 2. Autentikasi dan Role

Buka:
1. `app/Modules/Authentication/Routes/web.php`
2. `app/Modules/Authentication/Controllers/AuthController.php`
3. `app/Modules/Authentication/Services/AuthService.php`
4. `app/Modules/Authentication/Requests/SignInRequest.php`
5. `app/Modules/Authentication/Controllers/SignUpController.php`
6. `app/Modules/Authentication/Controllers/DemoSuperAdminController.php`
7. `app/Modules/Authentication/Models/User.php`
8. `resources/views/pages/auth/signin.blade.php`

Alur demo:
- Buka `/signin`, login `budi.santoso@email.com` / `password` -> diarahkan ke `/dashboard/peserta` (redirect profil).
- Logout lalu login `organizer@arenahub.id` / `password` -> `/dashboard/penyelenggara`.
- Buka `/masuk-superadmin` -> `/dashboard/admin`.

## 3. Halaman Publik dan Katalog Turnamen

Buka:
1. `app/Modules/PublicPages/Routes/web.php`
2. `app/Modules/PublicPages/Controllers/PublicHomeController.php`
3. `app/Modules/PublicPages/Controllers/PublicTournamentController.php`
4. `app/Modules/Tournaments/Services/TournamentCatalogService.php`
5. `app/Modules/Tournaments/Services/StaticTournamentCatalogService.php`
6. `app/Modules/Games/Services/GameCatalog.php`
7. `resources/views/pages/public/home.blade.php`
8. `resources/views/pages/public/detail-turnamen.blade.php`

Poin presentasi:
- Closure besar yang dulu ada di route dipindah ke `StaticTournamentCatalogService`.
- Format data turnamen publik terpusat di `TournamentCatalogService`.

## 4. Alur Peserta

Buka:
1. `app/Modules/Participants/Routes/web.php`
2. `app/Modules/Participants/Controllers/ParticipantDashboardController.php`
3. `app/Modules/Participants/Services/ParticipantDashboardService.php`
4. `app/Modules/Participants/Controllers/ParticipantProfileController.php`
5. `app/Modules/Registrations/Routes/web.php`
6. `app/Modules/Participants/Controllers/ParticipantRegistrationController.php`
7. `app/Modules/Registrations/Requests/StoreRegistrationRequest.php`
8. `app/Modules/Registrations/Services/RegistrationService.php`
9. `app/Modules/Payments/Routes/web.php`
10. `app/Modules/Participants/Controllers/ParticipantPaymentController.php`
11. `app/Modules/Payments/Requests/ProcessPaymentRequest.php`
12. `app/Modules/Payments/Services/PaymentService.php`
13. `app/Modules/Notifications/Services/NotificationService.php`

Poin presentasi:
- `PageController` 1.129 baris dipecah per fitur role.
- Controller peserta memanggil service domain `Registrations` dan `Payments`.
- Pembayaran memakai transaksi database untuk status pendaftaran + escrow + notifikasi.

## 5. Alur Penyelenggara

Buka:
1. `app/Modules/Organizers/Routes/web.php`
2. `app/Modules/Organizers/Controllers/OrganizerDashboardController.php`
3. `app/Modules/Organizers/Services/OrganizerDashboardService.php`
4. `app/Modules/Organizers/Controllers/OrganizerTournamentController.php`
5. `app/Modules/Organizers/Requests/StoreTournamentRequest.php`
6. `app/Modules/Organizers/Requests/SubmitTournamentPaymentRequest.php`
7. `app/Modules/Tournaments/Services/TournamentService.php`
8. `app/Modules/Tournaments/Services/TournamentPackage.php`
9. `resources/views/pages/organizer/buat-turnamen.blade.php`

Poin presentasi:
- Validasi pindah ke Form Request.
- Pembuatan turnamen + perhitungan paket + escrow platform ada di service.
- Route name, URL, dan tampilan tidak berubah.

## 6. Bracket dan Pertandingan

Buka:
1. `app/Modules/Matches/Routes/web.php`
2. `app/Modules/Organizers/Controllers/OrganizerBracketController.php`
3. `app/Modules/Matches/Services/BracketService.php` (method `generateForTournament` dan `buildDoubleElimination`)
4. `app/Modules/Organizers/Controllers/OrganizerMatchController.php`
5. `app/Modules/Organizers/Requests/UpdateMatchRoomRequest.php`
6. `app/Modules/Organizers/Requests/ReportWinnerRequest.php`
7. `app/Modules/Matches/Services/MatchService.php`
8. `app/Modules/Matches/Models/TournamentMatch.php`
9. `resources/views/pages/organizer/bracket.blade.php`

Poin presentasi:
- Generate bracket memakai transaksi database dan mengisi referensi match berikutnya.
- Laporan pemenang memperbarui slot bracket, status final, escrow hadiah, dan notifikasi peserta.

## 7. Admin

Buka:
1. `app/Modules/Admin/Routes/web.php`
2. `app/Modules/Admin/Controllers/AdminDashboardController.php`
3. `app/Modules/Admin/Services/AdminDashboardService.php`
4. `app/Modules/Admin/Controllers/AdminTournamentController.php`
5. `app/Modules/Admin/Services/AdminTournamentService.php`
6. `app/Modules/Admin/Controllers/AdminPayoutController.php`
7. `app/Modules/Admin/Services/AdminPayoutService.php`
8. `app/Modules/Admin/Controllers/AdminUserController.php` + `AdminUserService.php`
9. `app/Modules/Admin/Controllers/AdminReportController.php` + `AdminReportService.php`
10. `resources/views/pages/admin/dashboard.blade.php`

Poin presentasi:
- Satu `AdminController` dipecah per fitur: dashboard, turnamen, user, payout, laporan, aktivitas, pengaturan.
- Verifikasi turnamen dan pencairan hadiah memakai transaksi database dan notifikasi.

## 8. API dan Pengujian

Buka:
1. `routes/api.php`
2. `app/Modules/Tournaments/Routes/api.php`
3. `app/Modules/Tournaments/Controllers/TournamentApiController.php`
4. `app/Modules/Tournaments/Resources/TournamentResource.php`
5. `tests/Feature/ArenaHubRefactorSmokeTest.php`
6. `tests/Feature/RefactorTahap2SmokeTest.php`

Perintah demo:
```bash
php artisan route:list
php artisan test
php artisan serve
```

Endpoint API:
```bash
curl http://127.0.0.1:8000/api/tournaments
curl http://127.0.0.1:8000/api/tournaments/1
```
