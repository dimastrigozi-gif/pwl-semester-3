<?php

use App\Modules\Participants\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/turnamen/{id}/bayar', [PageController::class, 'pembayaran'])->name('pembayaran');
Route::post('/turnamen/{id}/bayar', [PageController::class, 'prosesPembayaran'])->middleware('role:peserta,organizer')->name('pembayaran.proses');
