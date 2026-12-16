<?php

use App\Modules\Participants\Controllers\ParticipantPaymentController;
use Illuminate\Support\Facades\Route;

Route::get('/turnamen/{id}/bayar', [ParticipantPaymentController::class, 'show'])->name('pembayaran');
Route::post('/turnamen/{id}/bayar', [ParticipantPaymentController::class, 'process'])
    ->middleware('role:peserta,organizer')
    ->name('pembayaran.proses');
