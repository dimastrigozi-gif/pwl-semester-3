# Pembagian Tanggung Jawab Tim

Pembagian ini membagi **kepemilikan perawatan fitur dan file presentasi**. Model dan service domain tetap dipakai bersama dan tidak boleh digandakan hanya karena dipakai role lain.

## Anggota 1 — Authentication dan Peserta

**Fitur:** login, register, logout, auto-login demo Super Admin, dashboard peserta, profil, pengaturan, turnamen saya, jadwal, notifikasi peserta.

**File utama:**
- `app/Modules/Authentication/Controllers/AuthController.php`
- `app/Modules/Authentication/Controllers/SignUpController.php`
- `app/Modules/Authentication/Controllers/DemoSuperAdminController.php`
- `app/Modules/Authentication/Requests/SignInRequest.php`
- `app/Modules/Authentication/Requests/SignUpRequest.php`
- `app/Modules/Authentication/Services/AuthService.php`
- `app/Modules/Authentication/Models/User.php`
- `app/Modules/Authentication/Routes/web.php`
- `app/Modules/Participants/Controllers/ParticipantDashboardController.php`
- `app/Modules/Participants/Controllers/ParticipantProfileController.php`
- `app/Modules/Participants/Controllers/ParticipantTournamentController.php`
- `app/Modules/Participants/Controllers/ParticipantNotificationController.php`
- `app/Modules/Participants/Services/ParticipantDashboardService.php`
- `app/Modules/Participants/Services/ParticipantProfileService.php`
- `app/Modules/Participants/Routes/web.php`
- `app/Modules/Notifications/Services/NotificationService.php`
- View: `resources/views/auth/*`, `resources/views/participant/{dashboard/*,profile/*,settings/*,tournaments/{index,schedule}.blade.php}`

## Anggota 2 — Penyelenggara dan Turnamen

**Fitur:** login/akses penyelenggara, dashboard penyelenggara, daftar turnamen penyelenggara, buat turnamen, pengajuan pembayaran biaya platform, mulai turnamen, paket penyelenggara.

**File utama:**
- `app/Modules/Organizers/Controllers/OrganizerDashboardController.php`
- `app/Modules/Organizers/Controllers/OrganizerTournamentController.php`
- `app/Modules/Organizers/Controllers/OrganizerPackageController.php`
- `app/Modules/Organizers/Requests/StoreTournamentRequest.php`
- `app/Modules/Organizers/Requests/SubmitTournamentPaymentRequest.php`
- `app/Modules/Organizers/Services/OrganizerDashboardService.php`
- `app/Modules/Organizers/Routes/web.php`
- `app/Modules/Tournaments/Controllers/TournamentApiController.php` (koordinasi dengan Anggota 4)
- `app/Modules/Tournaments/Models/Tournament.php`
- `app/Modules/Tournaments/Services/TournamentCatalogService.php`
- `app/Modules/Tournaments/Services/StaticTournamentCatalogService.php`
- `app/Modules/Tournaments/Services/TournamentPackage.php`
- `app/Modules/Tournaments/Services/TournamentService.php`
- `app/Modules/Tournaments/Resources/TournamentResource.php`
- `app/Modules/PublicPages/Controllers/*`, `app/Modules/PublicPages/Routes/web.php`
- `app/Modules/Games/Services/GameCatalog.php`
- View: `resources/views/organizer/{dashboard/index,tournaments/*}.blade.php`, `resources/views/public/*`

## Anggota 3 — Registrasi, Tim, dan Pembayaran

**Fitur:** pendaftaran turnamen dari sisi peserta, pengelolaan data tim, pembayaran pendaftaran, escrow, dompet, riwayat transaksi/aktivitas.

**File utama:**
- `app/Modules/Participants/Controllers/ParticipantRegistrationController.php`
- `app/Modules/Participants/Controllers/ParticipantPaymentController.php`
- `app/Modules/Registrations/Models/Registration.php`
- `app/Modules/Registrations/Requests/StoreRegistrationRequest.php`
- `app/Modules/Registrations/Services/RegistrationService.php`
- `app/Modules/Registrations/Routes/web.php`
- `app/Modules/Teams/Models/Team.php`
- `app/Modules/Payments/Models/Wallet.php`
- `app/Modules/Payments/Models/EscrowTransaction.php`
- `app/Modules/Payments/Requests/ProcessPaymentRequest.php`
- `app/Modules/Payments/Services/PaymentService.php`
- `app/Modules/Payments/Routes/web.php`
- `app/Modules/ActivityLogs/Models/ActivityLog.php`
- View: `resources/views/participant/registrations/create.blade.php`, `resources/views/participant/payments/create.blade.php`

## Anggota 4 — Matches, Admin, dan API

**Fitur:** bracket, room pertandingan, laporan pemenang, dashboard/admin pengelolaan user & turnamen, verifikasi, pencairan, laporan, API turnamen.

**File utama:**
- `app/Modules/Organizers/Controllers/OrganizerBracketController.php`
- `app/Modules/Organizers/Controllers/OrganizerMatchController.php`
- `app/Modules/Organizers/Requests/UpdateMatchRoomRequest.php`
- `app/Modules/Organizers/Requests/ReportWinnerRequest.php`
- `app/Modules/Matches/Models/TournamentMatch.php`
- `app/Modules/Matches/Services/BracketService.php`
- `app/Modules/Matches/Services/MatchService.php`
- `app/Modules/Matches/Routes/web.php`
- `app/Modules/Admin/Controllers/*`
- `app/Modules/Admin/Services/*`
- `app/Modules/Admin/Routes/web.php`
- `app/Modules/Tournaments/Controllers/TournamentApiController.php`
- `app/Modules/Tournaments/Routes/api.php`
- `app/Modules/Tournaments/Resources/TournamentResource.php`
- `routes/api.php`
- View: `resources/views/organizer/brackets/show.blade.php`, `resources/views/superadmin/*`

## Aturan Kolaborasi

1. Perubahan model/service domain harus dikoordinasikan dengan pemilik domain.
2. Jangan menambah controller role baru yang menangani role lain.
3. Jangan mengubah URL/route name tanpa memperbarui semua view dan test.
4. Jalankan `php artisan test` dan `php artisan route:list` sebelum merge.
