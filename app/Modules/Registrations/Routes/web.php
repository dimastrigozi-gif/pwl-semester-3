<?php

use App\Modules\Participants\Controllers\ParticipantRegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/turnamen/{id}/daftar', [ParticipantRegistrationController::class, 'create'])->name('pendaftaran');
Route::post('/turnamen/{id}/daftar', [ParticipantRegistrationController::class, 'store'])
    ->middleware('role:peserta,organizer')
    ->name('pendaftaran.store');
