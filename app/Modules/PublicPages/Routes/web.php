<?php

use App\Modules\PublicPages\Controllers\PublicHomeController;
use App\Modules\PublicPages\Controllers\PublicPageController;
use App\Modules\PublicPages\Controllers\PublicTournamentController;
use Illuminate\Support\Facades\Route;

// Halaman publik utama
Route::get('/', [PublicHomeController::class, 'home'])->name('home');

// Jelajah turnamen
Route::get('/daftar-turnamen', [PublicTournamentController::class, 'index'])->name('daftar-turnamen');
Route::get('/turnamen', [PublicTournamentController::class, 'index'])->name('turnamen');
Route::get('/cari-turnamen', [PublicTournamentController::class, 'search'])->name('cari-turnamen');

// Detail turnamen premium/demo berbasis slug (data statis, tanpa database)
Route::get('/turnamen/{slug}', [PublicTournamentController::class, 'premiumShow'])
    ->whereIn('slug', ['mlbb-16-team', 'mlbb-8-team', 'ukm-rpb-cup-efootball', 'mlbb-poliwangi-cup', 'reguler-16-team', 'reguler-8-team'])
    ->name('detail-turnamen.premium');

// Detail turnamen dari database
Route::get('/turnamen/{id}', [PublicTournamentController::class, 'show'])->name('detail-turnamen');

// Halaman informasi
Route::get('/tentang', [PublicPageController::class, 'about'])->name('tentang');

// Placeholder detail turnamen demo & promosi
Route::get('/tournaments/{slug}', [PublicTournamentController::class, 'spotlightShow'])
    ->name('pages.public.tournaments.show');
