<?php

use App\Modules\Organizers\Controllers\OrganizerBracketController;
use App\Modules\Organizers\Controllers\OrganizerDashboardController;
use App\Modules\Organizers\Controllers\OrganizerPackageController;
use App\Modules\Organizers\Controllers\OrganizerTournamentController;
use Illuminate\Support\Facades\Route;

// Halaman paket penyelenggara (publik)
Route::get('/paket-penyelenggara', [OrganizerPackageController::class, 'index'])->name('paket-penyelenggara');
Route::get('/paket-penyelenggara/pilih/{paket}', [OrganizerPackageController::class, 'select'])->name('paket-penyelenggara.pilih');

// Alias dashboard penyelenggara: /dashboard/penyelenggara
Route::get('/dashboard/penyelenggara', [OrganizerDashboardController::class, 'dashboard'])
    ->middleware('role:organizer')
    ->name('penyelenggara.dashboard');

// Area penyelenggara
Route::prefix('organizer')->name('organizer.')->middleware('role:organizer')->group(function () {
    Route::get('/dashboard', [OrganizerDashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/turnamen-saya', [OrganizerDashboardController::class, 'turnamenSaya'])->name('turnamen-saya');

    Route::get('/turnamen/{id}/bracket', [OrganizerBracketController::class, 'show'])->name('bracket');
    Route::post('/turnamen/{id}/bracket', [OrganizerBracketController::class, 'generate'])->name('bracket.generate');
    Route::post('/turnamen/{id}/mulai', [OrganizerTournamentController::class, 'start'])->name('mulai-turnamen');

    Route::get('/buat-turnamen', [OrganizerTournamentController::class, 'create'])->name('buat-turnamen');
    Route::post('/buat-turnamen', [OrganizerTournamentController::class, 'store'])->name('simpan-turnamen');
    Route::post('/status-pembayaran', [OrganizerTournamentController::class, 'statusPembayaran'])->name('status-pembayaran');
});
