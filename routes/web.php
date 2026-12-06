<?php

use App\Http\Controllers\OrganizerController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// halaman publik
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/daftar-turnamen', [PageController::class, 'daftarTurnamen'])->name('daftar-turnamen');
Route::get('/cari-turnamen', [PageController::class, 'cariTurnamen'])->name('cari-turnamen');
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

// auth sederhana (session manual, TODO: ganti Auth Laravel nanti)
Route::get('/signin', [PageController::class, 'signInForm'])->name('signin');
Route::post('/signin', [PageController::class, 'signIn']);
Route::get('/signup', [PageController::class, 'signUpForm'])->name('signup');
Route::post('/signup', [PageController::class, 'signUp']);
Route::post('/logout', [PageController::class, 'logout'])->name('logout');

// dashboard user: pusat kendali peserta & penyelenggara
Route::get('/dashboard', [PageController::class, 'dashboardUser'])->middleware('auth')->name('dashboard');

// dashboard demo (super admin & peserta)
Route::middleware('role:super_admin')->group(function () {
    Route::get('/dashboard/admin', [PageController::class, 'dashboardAdmin'])->name('admin.dashboard');
    Route::post('/dashboard/admin/turnamen/{id}/verifikasi', [PageController::class, 'verifikasiTurnamen'])->name('admin.verifikasi-turnamen');
    Route::post('/dashboard/admin/pencairan/{id}/cairkan', [PageController::class, 'cairkanPencairan'])->name('admin.cairkan-pencairan');
});

Route::get('/dashboard/peserta', [PageController::class, 'dashboardPeserta'])->middleware('role:peserta,organizer')->name('peserta.dashboard');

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
