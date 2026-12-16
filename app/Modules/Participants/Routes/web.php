<?php

use App\Modules\Participants\Controllers\ParticipantDashboardController;
use App\Modules\Participants\Controllers\ParticipantNotificationController;
use App\Modules\Participants\Controllers\ParticipantProfileController;
use App\Modules\Participants\Controllers\ParticipantTournamentController;
use Illuminate\Support\Facades\Route;

// Halaman peserta (tanpa middleware role khusus agar perilaku lama tetap)
Route::get('/turnamen-saya', [ParticipantTournamentController::class, 'turnamenSaya'])->name('turnamen-saya');
Route::get('/jadwal', [ParticipantTournamentController::class, 'jadwal'])->name('jadwal');

// Profil dan pengaturan akun
Route::get('/profil', [ParticipantProfileController::class, 'profil'])->name('profil');
Route::get('/pengaturan', [ParticipantProfileController::class, 'pengaturanBantuan'])
    ->middleware('role:peserta,organizer')
    ->name('peserta.pengaturan');

// Hub dashboard pengguna login
Route::get('/dashboard', [ParticipantDashboardController::class, 'dashboardUser'])
    ->middleware('auth')
    ->name('dashboard');

// Alias dashboard peserta diarahkan ke profil
Route::get('/dashboard/peserta', [ParticipantDashboardController::class, 'dashboardEntry'])
    ->middleware('role:peserta,organizer')
    ->name('peserta.dashboard');

// Tandai notifikasi peserta sudah dibaca
Route::post('/dashboard/peserta/notifikasi/read', [ParticipantNotificationController::class, 'markRead'])
    ->middleware('role:peserta,organizer')
    ->name('peserta.notifications.read');
