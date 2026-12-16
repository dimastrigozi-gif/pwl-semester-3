<?php

use App\Modules\Participants\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/turnamen/{id}/daftar', [PageController::class, 'pendaftaran'])->name('pendaftaran');
Route::post('/turnamen/{id}/daftar', [PageController::class, 'simpanPendaftaran'])->middleware('role:peserta,organizer')->name('pendaftaran.store');
