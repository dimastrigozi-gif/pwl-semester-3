<?php

use App\Modules\Organizers\Controllers\OrganizerMatchController;
use Illuminate\Support\Facades\Route;

// Aksi penyelenggara terhadap pertandingan (room dan laporan pemenang)
Route::prefix('organizer')->name('organizer.')->middleware('role:organizer')->group(function () {
    Route::post('/match/{match}/room', [OrganizerMatchController::class, 'saveRoom'])->name('match.room');
    Route::post('/match/{match}/winner', [OrganizerMatchController::class, 'reportWinner'])->name('match.winner');
});
