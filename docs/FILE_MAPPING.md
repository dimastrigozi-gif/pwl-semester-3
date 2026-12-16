# Pemetaan File Refactoring Modular

Checkpoint Git sebelum refactoring: tag `pre-modular-refactor`.

## A. File PHP Dipindahkan

| File lama | Lokasi baru | Alasan | Perubahan namespace | Status |
|---|---|---|---|---|
| `app/Models/User.php` | `app/Modules/Authentication/Models/User.php` | Model autentikasi | `App\Models\User` → `App\Modules\Authentication\Models\User` | Selesai |
| `app/Models/Tournament.php` | `app/Modules/Tournaments/Models/Tournament.php` | Domain turnamen | `App\Models\Tournament` → `App\Modules\Tournaments\Models\Tournament` | Selesai |
| `app/Models/Registration.php` | `app/Modules/Registrations/Models/Registration.php` | Domain pendaftaran | `App\Models\Registration` → `App\Modules\Registrations\Models\Registration` | Selesai |
| `app/Models/Team.php` | `app/Modules/Teams/Models/Team.php` | Domain tim | `App\Models\Team` → `App\Modules\Teams\Models\Team` | Selesai |
| `app/Models/TournamentMatch.php` | `app/Modules/Matches/Models/TournamentMatch.php` | Domain pertandingan | `App\Models\TournamentMatch` → `App\Modules\Matches\Models\TournamentMatch` | Selesai |
| `app/Models/EscrowTransaction.php` | `app/Modules/Payments/Models/EscrowTransaction.php` | Domain pembayaran | `App\Models\EscrowTransaction` → `App\Modules\Payments\Models\EscrowTransaction` | Selesai |
| `app/Models/Wallet.php` | `app/Modules/Payments/Models/Wallet.php` | Domain pembayaran | `App\Models\Wallet` → `App\Modules\Payments\Models\Wallet` | Selesai |
| `app/Models/AppNotification.php` | `app/Modules/Notifications/Models/AppNotification.php` | Domain notifikasi | `App\Models\AppNotification` → `App\Modules\Notifications\Models\AppNotification` | Selesai |
| `app/Models/ActivityLog.php` | `app/Modules/ActivityLogs/Models/ActivityLog.php` | Domain log aktivitas | `App\Models\ActivityLog` → `App\Modules\ActivityLogs\Models\ActivityLog` | Selesai |
| `app/Http/Middleware/EnsureRole.php` | `app/Shared/Middleware/EnsureRole.php` | Middleware lintas role | `App\Http\Middleware` → `App\Shared\Middleware` | Selesai |
| `app/Support/TournamentPackage.php` | `app/Modules/Tournaments/Services/TournamentPackage.php` | Business logic turnamen | `App\Support` → `App\Modules\Tournaments\Services` | Selesai |
| `app/Support/UnicodeSanitizer.php` | `app/Shared/Helpers/UnicodeSanitizer.php` | Helper lintas module | `App\Support` → `App\Shared\Helpers` | Selesai |
| `app/Http/Controllers/OrganizerController.php` | `app/Modules/Organizers/Controllers/OrganizerController.php` | Controller role organizer | `App\Http\Controllers` → `App\Modules\Organizers\Controllers` | Selesai |
| `app/Http/Controllers/PageController.php` | `app/Modules/Participants/Controllers/PageController.php` | Controller participant/public | `App\Http\Controllers` → `App\Modules\Participants\Controllers` | Selesai |

## B. Controller Baru dari Pemisahan PageController

| File baru | Isi | Sumber |
|---|---|---|
| `app/Modules/Authentication/Controllers/AuthController.php` | `autoLoginSuperAdmin`, `loginEntry`, `signIn*`, `signUp*`, `logout` | Metode auth dari PageController |
| `app/Modules/Admin/Controllers/AdminController.php` | Dashboard admin, users, tournaments, activity, laporan, pengaturan, verifikasi, pencairan | Metode admin dari PageController |
| `app/Modules/Participants/Controllers/PageController.php` | Halaman publik, pendaftaran, pembayaran, profil, pengaturan, dashboard peserta | Sisa metode PageController |

## C. Service Baru

| File baru | Isi |
|---|---|
| `app/Modules/Matches/Services/BracketService.php` | Pembangunan bracket double elimination (dipindah dari OrganizerController) |
| `app/Modules/Matches/Services/MatchService.php` | Simpan room dan laporan pemenang (dipindah dari OrganizerController) |
| `app/Modules/Registrations/Services/RegistrationService.php` | Pembuatan data pendaftaran (dipindah dari PageController) |
| `app/Modules/Payments/Services/PaymentService.php` | Pencatatan pembayaran + escrow + notifikasi (dipindah dari PageController) |
| `app/Modules/Tournaments/Services/TournamentPackage.php` | Hitungan paket turnamen (dipindah dari App\Support) |

## D. Request Baru

| File baru | Validasi |
|---|---|
| `app/Modules/Registrations/Requests/StoreRegistrationRequest.php` | Validasi pendaftaran turnamen |
| `app/Modules/Payments/Requests/ProcessPaymentRequest.php` | Validasi pembayaran pendaftaran |

## E. Route

| File lama | Lokasi baru |
|---|---|
| Isi `routes/web.php` (public/tournament) | `app/Modules/Tournaments/Routes/web.php` |
| Isi `routes/web.php` (auth) | `app/Modules/Authentication/Routes/web.php` |
| Isi `routes/web.php` (participant) | `app/Modules/Participants/Routes/web.php` |
| Isi `routes/web.php` (pendaftaran) | `app/Modules/Registrations/Routes/web.php` |
| Isi `routes/web.php` (pembayaran) | `app/Modules/Payments/Routes/web.php` |
| Isi `routes/web.php` (admin) | `app/Modules/Admin/Routes/web.php` |
| Isi `routes/web.php` (organizer) | `app/Modules/Organizers/Routes/web.php` |
| Isi `routes/web.php` (match room/winner) | `app/Modules/Matches/Routes/web.php` |
| `routes/web.php` | Hanya file gabung module + fallback |
| `routes/api.php` | `app/Modules/Tournaments/Routes/api.php` + `TournamentApiController` |

Nama route lama, method HTTP, dan middleware role dipertahankan.

## F. View Dipindahkan

| File lama | Lokasi baru |
|---|---|
| `resources/views/pages/signin.blade.php` | `resources/views/pages/auth/signin.blade.php` |
| `resources/views/pages/signup.blade.php` | `resources/views/pages/auth/signup.blade.php` |
| `resources/views/pages/home.blade.php` | `resources/views/pages/public/home.blade.php` |
| `resources/views/pages/tentang.blade.php` | `resources/views/pages/public/tentang.blade.php` |
| `resources/views/pages/cari-turnamen.blade.php` | `resources/views/pages/public/cari-turnamen.blade.php` |
| `resources/views/pages/detail-turnamen.blade.php` | `resources/views/pages/public/detail-turnamen.blade.php` |
| `resources/views/pages/paket-penyelenggara.blade.php` | `resources/views/pages/public/paket-penyelenggara.blade.php` |
| `resources/views/pages/404.blade.php` | `resources/views/pages/public/404.blade.php` |
| `resources/views/pages/tournaments/index.blade.php` | `resources/views/pages/public/tournaments/index.blade.php` |
| `resources/views/tournaments/show.blade.php` | `resources/views/pages/public/tournaments/show.blade.php` |
| `resources/views/pages/pendaftaran.blade.php` | `resources/views/pages/peserta/pendaftaran.blade.php` |
| `resources/views/pages/pembayaran.blade.php` | `resources/views/pages/peserta/pembayaran.blade.php` |
| `resources/views/pages/turnamen-saya.blade.php` | `resources/views/pages/peserta/turnamen-saya.blade.php` |
| `resources/views/pages/jadwal.blade.php` | `resources/views/pages/peserta/jadwal.blade.php` |
| `resources/views/pages/profil.blade.php` | `resources/views/pages/peserta/profil.blade.php` |
| `resources/views/pages/dashboard.blade.php` | `resources/views/pages/peserta/dashboard-hub.blade.php` |
| `resources/views/pages/dashboard-user.blade.php` | `resources/views/pages/peserta/dashboard-user.blade.php` |

View organizer, admin, dan komponen tidak dipindahkan; tetap di lokasi lama agar desain tidak berubah.

## G. File Diubah (bukan dipindahkan)

- `bootstrap/app.php`
- `routes/web.php`, `routes/api.php`
- `app/Console/Commands/CleanUnicodeData.php`
- `database/factories/UserFactory.php`
- `database/seeders/DatabaseSeeder.php`, `database/seeders/PesertaDashboardSeeder.php`
- `app/Modules/Participants/Controllers/PageController.php`
- `app/Modules/Organizers/Controllers/OrganizerController.php`
- `app/Modules/Authentication/Controllers/AuthController.php` (baru, isi dari PageController)
- `app/Modules/Admin/Controllers/AdminController.php` (baru, isi dari PageController)
- `app/Modules/Tournaments/Controllers/TournamentApiController.php` (baru)
- `app/Modules/Tournaments/Resources/TournamentResource.php` (baru)
- Semua model module (namespace + relasi)
- `resources/views/pages/public/detail-turnamen.blade.php`
- `resources/views/pages/organizer/buat-turnamen.blade.php`
- `resources/views/pages/admin/turnamen-detail.blade.php`
- `tests/Feature/ArenaHubRefactorSmokeTest.php` (baru)
