<?php

use App\Modules\Organizers\Controllers\OrganizerController;
use Illuminate\Support\Facades\Route;

Route::prefix('organizer')->name('organizer.')->middleware('role:organizer')->group(function () {
    Route::post('/match/{match}/room', [OrganizerController::class, 'simpanRoom'])->name('match.room');
    Route::post('/match/{match}/winner', [OrganizerController::class, 'laporPemenang'])->name('match.winner');
});
