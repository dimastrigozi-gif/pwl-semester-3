<?php

use App\Modules\Organizers\Controllers\OrganizerController;
use App\Modules\Participants\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/paket-penyelenggara', [PageController::class, 'paketPenyelenggara'])->name('paket-penyelenggara');
Route::get('/paket-penyelenggara/pilih/{paket}', [PageController::class, 'pilihPaket'])->name('paket-penyelenggara.pilih');

// dashboard penyelenggara (alias hub: /dashboard/penyelenggara)
Route::get('/dashboard/penyelenggara', [OrganizerController::class, 'dashboard'])->middleware('role:organizer')->name('penyelenggara.dashboard');

// organizer
Route::prefix('organizer')->name('organizer.')->middleware('role:organizer')->group(function () {
    Route::get('/dashboard', [OrganizerController::class, 'dashboard'])->name('dashboard');
    Route::get('/turnamen-saya', [OrganizerController::class, 'turnamenSaya'])->name('turnamen-saya');
    Route::get('/turnamen/{id}/bracket', [OrganizerController::class, 'bracket'])->name('bracket');
    Route::post('/turnamen/{id}/bracket', [OrganizerController::class, 'generateBracket'])->name('bracket.generate');
    Route::post('/turnamen/{id}/mulai', [OrganizerController::class, 'mulaiTurnamen'])->name('mulai-turnamen');
    Route::get('/buat-turnamen', [OrganizerController::class, 'buatTurnamenForm'])->name('buat-turnamen');
    Route::post('/buat-turnamen', [OrganizerController::class, 'simpanTurnamen'])->name('simpan-turnamen');
    Route::post('/status-pembayaran', [OrganizerController::class, 'statusPembayaran'])->name('status-pembayaran');
});
