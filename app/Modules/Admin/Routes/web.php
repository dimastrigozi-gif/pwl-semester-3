<?php

use App\Modules\Admin\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// dashboard demo (super admin & peserta)
Route::middleware('role:super_admin,SUPER_ADMIN,admin')->group(function () {
    Route::get('/dashboard/admin', [AdminController::class, 'dashboardAdmin'])->name('admin.dashboard');
    Route::get('/dashboard/admin/turnamen', [AdminController::class, 'tournamentsAdmin'])->name('admin.tournaments');
    Route::get('/dashboard/admin/turnamen/{id}', [AdminController::class, 'turnamenDetailAdmin'])->name('admin.turnamen-detail');
    Route::get('/dashboard/admin/user', [AdminController::class, 'usersAdmin'])->name('admin.users');
    Route::get('/dashboard/admin/aktivitas', [AdminController::class, 'activityAdmin'])->name('admin.activity');
    Route::get('/dashboard/admin/laporan', [AdminController::class, 'reportAdmin'])->name('admin.laporan');
    Route::get('/dashboard/admin/pengaturan', [AdminController::class, 'settingsAdmin'])->name('admin.settings');
    Route::post('/dashboard/admin/turnamen/{id}/verifikasi', [AdminController::class, 'verifikasiTurnamen'])->name('admin.verifikasi-turnamen');
    Route::post('/dashboard/admin/pencairan/{id}/cairkan', [AdminController::class, 'cairkanPencairan'])->name('admin.cairkan-pencairan');
});
