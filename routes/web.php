<?php

use App\Http\Controllers\OrganizerController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// halaman publik
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/daftar-turnamen', [PageController::class, 'daftarTurnamen'])->name('daftar-turnamen');
Route::get('/turnamen', [PageController::class, 'daftarTurnamen'])->name('turnamen');
Route::get('/cari-turnamen', [PageController::class, 'cariTurnamen'])->name('cari-turnamen');

// detail paket premium berbasis slug (data statis frontend, tanpa database)
Route::get('/turnamen/{slug}', function (string $slug) {
    $premiumTournaments = [
        'mlbb-16-team' => [
            'id' => 7,
            'title' => 'MLBB Legends Cup — Premium 16 Team',
            'game_id' => 'mlbb',
            'package' => 'premium',
            'mode' => 'Online',
            'date_label' => 'Sabtu, 20 Desember 2026',
            'time' => '19:00',
            'participants' => 15,
            'quota' => 16,
            'price' => 500000,
            'prize_pool' => 5000000,
            'prize_1' => 3000000,
            'prize_2' => 1500000,
            'prize_mvp' => 500000,
            'status' => 'upcoming',
            'banner_image' => asset('images/posters/poster1.jpg'),
            'description' => 'MLBB Legends Cup premium untuk 16 tim terbaik. Pertandingan online dengan bracket double elimination, upper dan lower bracket, serta hadiah dikunci di escrow ArenaHub.',
            'organizer_name' => 'ArenaHub',
        ],
        'mlbb-8-team' => [
            'id' => 8,
            'title' => 'MLBB Legends Cup — Premium 8 Team',
            'game_id' => 'mlbb',
            'package' => 'premium',
            'mode' => 'Online',
            'date_label' => 'Minggu, 21 Desember 2026',
            'time' => '20:00',
            'participants' => 8,
            'quota' => 8,
            'price' => 750000,
            'prize_pool' => 3000000,
            'prize_1' => 1800000,
            'prize_2' => 900000,
            'prize_mvp' => 300000,
            'status' => 'berjalan',
            'current_round' => 'Round 2 (Semifinal)',
            'participants_list' => [
                ['team_name' => 'EVOS Glory', 'captain_name' => 'Oura', 'seed' => 1],
                ['team_name' => 'RRQ Hoshi', 'captain_name' => 'Albert', 'seed' => 2],
                ['team_name' => 'ONIC Esports', 'captain_name' => 'Butsss', 'seed' => 3],
                ['team_name' => 'Bigetron Alpha', 'captain_name' => 'Kairi', 'seed' => 4],
                ['team_name' => 'Alter Ego', 'captain_name' => 'Celiboy', 'seed' => 5],
                ['team_name' => 'Geek Fam', 'captain_name' => 'Baloy', 'seed' => 6],
                ['team_name' => 'Aura Fire', 'captain_name' => 'High', 'seed' => 7],
                ['team_name' => 'Fnatic ONIC', 'captain_name' => 'Kiboy', 'seed' => 8],
            ],
            'banner_image' => asset('images/posters/poster2.jpg'),
            'description' => 'MLBB Legends Cup premium untuk 8 tim pilihan. Format online double elimination dengan hadiah yang dikunci aman di escrow ArenaHub sampai juara ditetapkan.',
            'organizer_name' => 'ArenaHub',
        ],
        'ukm-rpb-cup-efootball' => [
            'id' => 3,
            'title' => 'TURNAMEN UKM RPB CUP EFOOTBALL',
            'game_id' => 'efootball',
            'package' => 'promosi',
            'mode' => 'Online',
            'date_label' => 'Sabtu, 27 Desember 2026',
            'time' => '19:00',
            'participants' => 15,
            'quota' => 16,
            'price' => 150000,
            'prize_pool' => 1500000,
            'prize_1' => 900000,
            'prize_2' => 450000,
            'prize_mvp' => 150000,
            'status' => 'upcoming',
            'banner_image' => asset('images/posters/poster3.jpg'),
            'description' => 'Turnamen UKM RPB Cup eFootball untuk 16 tim. Pertandingan online dengan bracket double elimination dan hadiah dikunci di escrow ArenaHub.',
            'organizer_name' => 'ArenaHub',
        ],
        'mlbb-poliwangi-cup' => [
            'id' => 1,
            'title' => 'TURNAMEN MLBB POLIWANGI CUP',
            'game_id' => 'mlbb',
            'package' => 'promosi',
            'mode' => 'Online',
            'date_label' => 'Minggu, 28 Desember 2026',
            'time' => '20:00',
            'participants' => 4,
            'quota' => 8,
            'price' => 250000,
            'prize_pool' => 1100000,
            'prize_1' => 660000,
            'prize_2' => 330000,
            'prize_mvp' => 110000,
            'status' => 'upcoming',
            'banner_image' => asset('images/posters/poster1.jpg'),
            'description' => 'Turnamen MLBB Poliwangi Cup untuk 8 tim. Format online double elimination dengan hadiah yang dikunci aman di escrow ArenaHub sampai juara ditetapkan.',
            'organizer_name' => 'ArenaHub',
        ],
        'reguler-16-team' => [
            'id' => 1,
            'title' => 'Turnamen Reguler 16 Tim',
            'game_id' => 'mlbb',
            'package' => 'reguler',
            'mode' => 'Online',
            'date_label' => 'Sabtu, 3 Januari 2027',
            'time' => '19:00',
            'participants' => 16,
            'quota' => 16,
            'price' => 30000,
            'prize_pool' => 330000,
            'prize_1' => 198000,
            'prize_2' => 99000,
            'prize_mvp' => 33000,
            'status' => 'berjalan',
            'current_round' => 'Round 2 (Semifinal)',
            'participants_list' => [
                ['team_name' => 'EVOS Glory', 'captain_name' => 'Oura', 'seed' => 1],
                ['team_name' => 'RRQ Hoshi', 'captain_name' => 'Albert', 'seed' => 2],
                ['team_name' => 'ONIC Esports', 'captain_name' => 'Butsss', 'seed' => 3],
                ['team_name' => 'Bigetron Alpha', 'captain_name' => 'Kairi', 'seed' => 4],
                ['team_name' => 'Alter Ego', 'captain_name' => 'Celiboy', 'seed' => 5],
                ['team_name' => 'Geek Fam', 'captain_name' => 'Baloy', 'seed' => 6],
                ['team_name' => 'Aura Fire', 'captain_name' => 'High', 'seed' => 7],
                ['team_name' => 'Rebellion Zion', 'captain_name' => 'Widy', 'seed' => 8],
                ['team_name' => 'Dewa United', 'captain_name' => 'Bottle', 'seed' => 9],
                ['team_name' => 'Team Liquid ID', 'captain_name' => 'Jayden', 'seed' => 10],
                ['team_name' => 'Fnatic ONIC', 'captain_name' => 'Kiboy', 'seed' => 11],
                ['team_name' => 'Sanz Esports', 'captain_name' => 'Vyn', 'seed' => 12],
                ['team_name' => 'Red Bull Rebellion', 'captain_name' => 'Rippo', 'seed' => 13],
                ['team_name' => 'TNC Pro Team', 'captain_name' => 'Tzy', 'seed' => 14],
                ['team_name' => 'Aura Esports', 'captain_name' => 'Ferxiic', 'seed' => 15],
                ['team_name' => 'BOOM Esports', 'captain_name' => 'Bla', 'seed' => 16],
            ],
            'banner_image' => asset('images/posters/poster1.jpg'),
            'description' => 'Turnamen reguler untuk 16 tim. Pertandingan online dengan bracket double elimination dan hadiah dikunci di escrow ArenaHub.',
            'organizer_name' => 'ArenaHub',
        ],
        'reguler-8-team' => [
            'id' => 3,
            'title' => 'Turnamen Reguler 8 Tim',
            'game_id' => 'mlbb',
            'package' => 'reguler',
            'mode' => 'Online',
            'date_label' => 'Minggu, 4 Januari 2027',
            'time' => '20:00',
            'participants' => 8,
            'quota' => 8,
            'price' => 50000,
            'prize_pool' => 250000,
            'prize_1' => 150000,
            'prize_2' => 75000,
            'prize_mvp' => 25000,
            'status' => 'selesai',
            'winner_1' => 'EVOS Glory',
            'winner_2' => 'RRQ Hoshi',
            'mvp' => 'Oura',
            'participants_list' => [
                ['team_name' => 'EVOS Glory', 'captain_name' => 'Oura', 'seed' => 1],
                ['team_name' => 'RRQ Hoshi', 'captain_name' => 'Albert', 'seed' => 2],
                ['team_name' => 'ONIC Esports', 'captain_name' => 'Butsss', 'seed' => 3],
                ['team_name' => 'Bigetron Alpha', 'captain_name' => 'Kairi', 'seed' => 4],
                ['team_name' => 'Alter Ego', 'captain_name' => 'Celiboy', 'seed' => 5],
                ['team_name' => 'Sanz Esports', 'captain_name' => 'Vyn', 'seed' => 6],
                ['team_name' => 'Red Bull Rebellion', 'captain_name' => 'Rippo', 'seed' => 7],
                ['team_name' => 'TNC Pro Team', 'captain_name' => 'Tzy', 'seed' => 8],
            ],
            'banner_image' => asset('images/posters/poster2.jpg'),
            'description' => 'Turnamen reguler untuk 8 tim. Format online double elimination dengan hadiah yang dikunci aman di escrow ArenaHub sampai juara ditetapkan.',
            'organizer_name' => 'ArenaHub',
        ],
    ];

    abort_unless(isset($premiumTournaments[$slug]), 404);

    return view('pages.detail-turnamen', [
        't' => $premiumTournaments[$slug],
        'participants' => $premiumTournaments[$slug]['participants_list'] ?? [],
    ]);
})->whereIn('slug', ['mlbb-16-team', 'mlbb-8-team', 'ukm-rpb-cup-efootball', 'mlbb-poliwangi-cup', 'reguler-16-team', 'reguler-8-team'])->name('detail-turnamen.premium');

Route::get('/turnamen/{id}', [PageController::class, 'detailTurnamen'])->name('detail-turnamen');
Route::get('/turnamen/{id}/daftar', [PageController::class, 'pendaftaran'])->name('pendaftaran');
Route::post('/turnamen/{id}/daftar', [PageController::class, 'simpanPendaftaran'])->middleware('role:peserta,organizer')->name('pendaftaran.store');
Route::get('/turnamen/{id}/bayar', [PageController::class, 'pembayaran'])->name('pembayaran');
Route::post('/turnamen/{id}/bayar', [PageController::class, 'prosesPembayaran'])->middleware('role:peserta,organizer')->name('pembayaran.proses');
Route::get('/turnamen-saya', [PageController::class, 'turnamenSaya'])->name('turnamen-saya');
Route::get('/jadwal', [PageController::class, 'jadwal'])->name('jadwal');
Route::get('/tentang', [PageController::class, 'tentang'])->name('tentang');
Route::get('/paket-penyelenggara', [PageController::class, 'paketPenyelenggara'])->name('paket-penyelenggara');
Route::get('/paket-penyelenggara/pilih/{paket}', [PageController::class, 'pilihPaket'])->name('paket-penyelenggara.pilih');
Route::get('/profil', [PageController::class, 'profil'])->name('profil');
Route::get('/pengaturan', [PageController::class, 'pengaturanBantuan'])->middleware('role:peserta,organizer')->name('peserta.pengaturan');

// placeholder detail turnamen demo & promosi (dipakai section "Paling dicari pekan ini")
Route::get('/tournaments/{slug}', function (string $slug) {
    $tournaments = [
        'demo' => [
            'slug' => 'demo',
            'title' => 'Demo Turnamen Mobile Legends',
            'status' => 'live',
            'status_label' => 'Live / Sedang Berjalan',
            'category' => 'Mobile Legends · Online',
            'pool' => 'Rp 0',
            'poster' => 'https://media.base44.com/images/public/6b0c252fc58711ea8e86ffef/985d8a2be27447c574983a15571bdb32_generated_image.png',
            'fallback' => 'images/posters/poster1.jpg',
        ],
        'promosi' => [
            'slug' => 'promosi',
            'title' => 'Turnamen Promosi Spesial',
            'status' => 'promosi',
            'status_label' => 'Promosi',
            'category' => 'Valorant · Online',
            'pool' => 'Rp 500.000',
            'poster' => 'https://media.base44.com/images/public/6b0c252fc58711ea8e86ffef/6d7b182014adce83e60bccefa2c868ae_generated_image.png',
            'fallback' => 'images/posters/poster2.jpg',
        ],
    ];

    abort_unless(isset($tournaments[$slug]), 404);

    return view('tournaments.show', ['t' => $tournaments[$slug]]);
})->name('tournaments.show');

// auto-login super admin untuk demo (buka URL langsung di browser)
Route::get('/masuk-superadmin', [PageController::class, 'autoLoginSuperAdmin'])->name('superadmin.autologin');
Route::get('/login', [PageController::class, 'loginEntry'])->name('login');

// auth sederhana (session manual, TODO: ganti Auth Laravel nanti)
Route::get('/signin', [PageController::class, 'signInForm'])->name('signin');
Route::post('/signin', [PageController::class, 'signIn']);
Route::get('/signup', [PageController::class, 'signUpForm'])->name('signup');
Route::post('/signup', [PageController::class, 'signUp']);
Route::post('/logout', [PageController::class, 'logout'])->name('logout');

// dashboard user: pusat kendali peserta & penyelenggara
Route::get('/dashboard', [PageController::class, 'dashboardUser'])->middleware('auth')->name('dashboard');

// dashboard demo (super admin & peserta)
Route::middleware('role:super_admin,SUPER_ADMIN,admin')->group(function () {
    Route::get('/dashboard/admin', [PageController::class, 'dashboardAdmin'])->name('admin.dashboard');
    Route::get('/dashboard/admin/turnamen', [PageController::class, 'tournamentsAdmin'])->name('admin.tournaments');
    Route::get('/dashboard/admin/turnamen/{id}', [PageController::class, 'turnamenDetailAdmin'])->name('admin.turnamen-detail');
    Route::get('/dashboard/admin/user', [PageController::class, 'usersAdmin'])->name('admin.users');
    Route::get('/dashboard/admin/aktivitas', [PageController::class, 'activityAdmin'])->name('admin.activity');
    Route::get('/dashboard/admin/laporan', [PageController::class, 'reportAdmin'])->name('admin.laporan');
    Route::get('/dashboard/admin/pengaturan', [PageController::class, 'settingsAdmin'])->name('admin.settings');
    Route::post('/dashboard/admin/turnamen/{id}/verifikasi', [PageController::class, 'verifikasiTurnamen'])->name('admin.verifikasi-turnamen');
    Route::post('/dashboard/admin/pencairan/{id}/cairkan', [PageController::class, 'cairkanPencairan'])->name('admin.cairkan-pencairan');
});

Route::get('/dashboard/peserta', function () {
    return redirect()->route('profil');
})->middleware('role:peserta,organizer')->name('peserta.dashboard');
Route::post('/dashboard/peserta/notifikasi/read', [PageController::class, 'markPesertaNotificationsRead'])->middleware('role:peserta,organizer')->name('peserta.notifications.read');

// dashboard penyelenggara (alias hub: /dashboard/penyelenggara)
Route::get('/dashboard/penyelenggara', [OrganizerController::class, 'dashboard'])->middleware('role:organizer')->name('penyelenggara.dashboard');

// organizer
Route::prefix('organizer')->name('organizer.')->middleware('role:organizer')->group(function () {
    Route::get('/dashboard', [OrganizerController::class, 'dashboard'])->name('dashboard');
    Route::get('/turnamen-saya', [OrganizerController::class, 'turnamenSaya'])->name('turnamen-saya');
    Route::get('/turnamen/{id}/bracket', [OrganizerController::class, 'bracket'])->name('bracket');
    Route::post('/turnamen/{id}/bracket', [OrganizerController::class, 'generateBracket'])->name('bracket.generate');
    Route::post('/turnamen/{id}/mulai', [OrganizerController::class, 'mulaiTurnamen'])->name('mulai-turnamen');
    Route::post('/match/{match}/room', [OrganizerController::class, 'simpanRoom'])->name('match.room');
    Route::post('/match/{match}/winner', [OrganizerController::class, 'laporPemenang'])->name('match.winner');
    Route::get('/buat-turnamen', [OrganizerController::class, 'buatTurnamenForm'])->name('buat-turnamen');
    Route::post('/buat-turnamen', [OrganizerController::class, 'simpanTurnamen'])->name('simpan-turnamen');
    Route::post('/status-pembayaran', [OrganizerController::class, 'statusPembayaran'])->name('status-pembayaran');
});

// apabila halamannya gak ada
Route::fallback(function () {
    return response()->view('pages.404', [], 404);
});
