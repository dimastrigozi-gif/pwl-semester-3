# Peta Alur Fitur ke Kode

Dokumen ini memetakan alur fitur dari route sampai database dan view.

## 1. Landing Page Publik

```text
GET /
-> app/Modules/PublicPages/Routes/web.php
-> PublicHomeController@home
-> TournamentCatalogService::homePayload()
-> Tournament (query) + TournamentPackage
-> view pages/public/home.blade.php
```

## 2. Daftar dan Pencarian Turnamen

```text
GET /daftar-turnamen atau /turnamen?game=mlbb
-> PublicTournamentController@index
-> TournamentCatalogService::indexPayload($game)
-> Tournament + relasi + withCount paid registrations
-> view pages/public/tournaments/index.blade.php

GET /cari-turnamen?q=&game=&tanggal=
-> PublicTournamentController@search
-> TournamentCatalogService::searchPayload()
-> view pages/public/cari-turnamen.blade.php
```

## 3. Detail Turnamen (Database, Premium, Demo)

```text
GET /turnamen/{id}
-> PublicTournamentController@show
-> TournamentCatalogService::findPublicTournament() + participants()
-> Registration (status paid)
-> view pages/public/detail-turnamen.blade.php

GET /turnamen/{slug}
-> PublicTournamentController@premiumShow
-> StaticTournamentCatalogService::findPremium()
-> view pages/public/detail-turnamen.blade.php

GET /tournaments/{slug}
-> PublicTournamentController@spotlightShow
-> StaticTournamentCatalogService::findSpotlight()
-> view pages/public/tournaments/show.blade.php
```

## 4. Login, Register, Logout

```text
GET/POST /signin
-> AuthController@signInForm / @signIn
-> SignInRequest
-> AuthService::attemptSignIn()
-> User (where email/username) + Hash::check
-> session + Auth::login
-> redirect penyelenggara.dashboard atau peserta.dashboard

GET/POST /signup
-> SignUpController@signUpForm / @signUp
-> SignUpRequest
-> AuthService::register()
-> User::create
-> redirect home

POST /logout
-> AuthController@logout
-> AuthService::logout()
-> redirect home

GET /masuk-superadmin
-> DemoSuperAdminController@autoLoginSuperAdmin
-> AuthService::findOrCreateSuperAdmin()
-> User + session
-> redirect admin.dashboard
```

## 5. Dashboard Peserta

```text
GET /dashboard
-> ParticipantDashboardController@dashboardUser
-> view pages/peserta/dashboard-hub.blade.php

GET /dashboard/peserta
-> ParticipantDashboardController@dashboardEntry
-> redirect profil

GET /profil
-> ParticipantProfileController@profil
-> ParticipantProfileService::profileData()
-> view pages/peserta/profil.blade.php

GET /pengaturan
-> ParticipantProfileController@pengaturanBantuan
-> ParticipantProfileService::settingsData()
-> view pages/peserta/pengaturan.blade.php
```

Dashboard data peserta (dipakai view `pages/peserta/dashboard.blade.php`):
```text
ParticipantDashboardService::dashboardData(User)
-> Registration + tournament + team
-> Wallet
-> TournamentMatch + team1/team2/winner/loser
-> NotificationService::forUser()
-> ActivityLog
-> view pages/peserta/dashboard.blade.php
```

Notifikasi:
```text
POST /dashboard/peserta/notifikasi/read
-> ParticipantNotificationController@markRead
-> NotificationService::markAllReadFor()
-> AppNotification update read_at
-> JSON {"ok": true}
```

## 6. Pendaftaran Turnamen (Peserta)

```text
GET /turnamen/{id}/daftar
-> app/Modules/Registrations/Routes/web.php
-> ParticipantRegistrationController@create
-> TournamentCatalogService::findPublicTournament()
-> view pages/peserta/pendaftaran.blade.php

POST /turnamen/{id}/daftar
-> ParticipantRegistrationController@store
-> StoreRegistrationRequest
-> RegistrationService::create()
-> Registration::create(status pending)
-> redirect detail-turnamen
```

## 7. Pembayaran dan Escrow (Peserta)

```text
GET /turnamen/{id}/bayar?reg={id}
-> app/Modules/Payments/Routes/web.php
-> ParticipantPaymentController@show
-> Registration::where(tournament_id, id)->find(reg)
-> view pages/peserta/pembayaran.blade.php

POST /turnamen/{id}/bayar
-> ParticipantPaymentController@process
-> ProcessPaymentRequest
-> PaymentService::markPaid()
-> DB::transaction:
   - Registration update status paid + paid_at
   - EscrowTransaction firstOrCreate type registration status held
   - NotificationService::create() -> AppNotification
-> redirect detail-turnamen
```

## 8. Dashboard dan Buat Turnamen (Penyelenggara)

```text
GET /dashboard/penyelenggara atau /organizer/dashboard
-> OrganizerDashboardController@dashboard
-> OrganizerDashboardService::dashboardData()
-> Tournament + paid count + Registration pending + EscrowTransaction platform_fee
-> view pages/organizer/dashboard.blade.php

GET /organizer/turnamen-saya
-> OrganizerDashboardController@turnamenSaya
-> OrganizerDashboardService::tournaments()
-> view pages/organizer/turnamen-saya.blade.php

GET /organizer/buat-turnamen
-> OrganizerTournamentController@create
-> GameCatalog::all()
-> view pages/organizer/buat-turnamen.blade.php

POST /organizer/buat-turnamen
-> OrganizerTournamentController@store
-> StoreTournamentRequest
-> TournamentService::createFromOrganizer()
-> TournamentPackage::breakdown() + Tournament::create
-> redirect organizer.turnamen-saya

POST /organizer/status-pembayaran
-> OrganizerTournamentController@statusPembayaran
-> SubmitTournamentPaymentRequest
-> TournamentService::createFromOrganizer(withPlatformEscrow: true)
-> Tournament::create + EscrowTransaction(type platform_fee, pending)
-> view pages/organizer/status-pembayaran.blade.php
```

## 9. Bracket, Room, dan Laporan Pemenang (Penyelenggara + Domain Matches)

```text
GET /organizer/turnamen/{id}/bracket
-> OrganizerBracketController@show
-> Tournament with teams + matches
-> view pages/organizer/bracket.blade.php

POST /organizer/turnamen/{id}/bracket
-> OrganizerBracketController@generate
-> BracketService::generateForTournament()
-> DB::transaction -> buildDoubleElimination() -> TournamentMatch::create
-> Tournament update bracket_generated_at
-> redirect organizer.bracket

POST /organizer/turnamen/{id}/mulai
-> OrganizerTournamentController@start
-> TournamentService::start()
-> cek paid registrations >= quota, matches exists
-> Tournament update status berjalan

POST /organizer/match/{match}/room
-> app/Modules/Matches/Routes/web.php
-> OrganizerMatchController@saveRoom
-> UpdateMatchRoomRequest
-> MatchService::saveRoom()
-> TournamentMatch update room_id/room_password

POST /organizer/match/{match}/winner
-> OrganizerMatchController@reportWinner
-> ReportWinnerRequest
-> MatchService::reportWinner()
-> DB::transaction:
   - TournamentMatch update winner/loser/status/played_at
   - update next winner/loser match slot
   - jika final: Tournament status selesai + EscrowTransaction prize pending
   - NotificationService::create() untuk peserta turnamen
```

## 10. Admin

```text
GET /dashboard/admin
-> AdminDashboardController@index
-> AdminDashboardService::dashboardData()
-> Tournament + EscrowTransaction + User
-> view pages/admin/dashboard.blade.php

GET /dashboard/admin/turnamen
GET /dashboard/admin/turnamen/{id}
-> AdminTournamentController@index / @show
-> view pages/admin/tournaments.blade.php / turnamen-detail.blade.php

POST /dashboard/admin/turnamen/{id}/verifikasi
-> AdminTournamentController@verify
-> AdminTournamentService::verify()
-> DB::transaction:
   - Tournament status mencari_peserta + verified_by/at
   - EscrowTransaction platform_fee pending -> paid
   - NotificationService::create() ke user role organizer
-> redirect admin.dashboard

GET /dashboard/admin/user
-> AdminUserController@index
-> AdminUserService::users()
-> User
-> view pages/admin/users.blade.php

GET /dashboard/admin/laporan
-> AdminReportController@index
-> AdminReportService::reportData()
-> User + Tournament + Registration + EscrowTransaction
-> view pages/admin/laporan.blade.php

POST /dashboard/admin/pencairan/{id}/cairkan
-> AdminPayoutController@release
-> AdminPayoutService::release()
-> EscrowTransaction update released
-> NotificationService::create() ke organizer
-> redirect admin.dashboard

GET /dashboard/admin/aktivitas -> AdminActivityController@index -> pages/admin/activity.blade.php
GET /dashboard/admin/pengaturan -> AdminSettingsController@index -> pages/admin/pengaturan.blade.php
```

## 11. API Turnamen

```text
GET /api/tournaments
-> routes/api.php -> app/Modules/Tournaments/Routes/api.php
-> TournamentApiController@index
-> Tournament::all()
-> TournamentResource::collection()->resolve()
-> JSON

GET /api/tournaments/{id}
-> TournamentApiController@show
-> Tournament::findOrFail($id)
-> TournamentResource::resolve()
-> JSON (404 jika tidak ada)
```
