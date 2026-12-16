<?php

use App\Modules\Participants\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/turnamen-saya', [PageController::class, 'turnamenSaya'])->name('turnamen-saya');
Route::get('/jadwal', [PageController::class, 'jadwal'])->name('jadwal');

Route::get('/profil', [PageController::class, 'profil'])->name('profil');
Route::get('/pengaturan', [PageController::class, 'pengaturanBantuan'])->middleware('role:peserta,organizer')->name('peserta.pengaturan');

// dashboard user: pusat kendali peserta & penyelenggara
Route::get('/dashboard', [PageController::class, 'dashboardUser'])->middleware('auth')->name('dashboard');

Route::get('/dashboard/peserta', function () {
    return redirect()->route('profil');
})->middleware('role:peserta,organizer')->name('peserta.dashboard');
Route::post('/dashboard/peserta/notifikasi/read', [PageController::class, 'markPesertaNotificationsRead'])->middleware('role:peserta,organizer')->name('peserta.notifications.read');
