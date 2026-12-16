<?php

use App\Modules\Admin\Controllers\AdminActivityController;
use App\Modules\Admin\Controllers\AdminDashboardController;
use App\Modules\Admin\Controllers\AdminPayoutController;
use App\Modules\Admin\Controllers\AdminReportController;
use App\Modules\Admin\Controllers\AdminSettingsController;
use App\Modules\Admin\Controllers\AdminTournamentController;
use App\Modules\Admin\Controllers\AdminUserController;
use Illuminate\Support\Facades\Route;

// Area admin: seluruh route dilindungi role super_admin/admin
Route::middleware('role:super_admin,SUPER_ADMIN,admin')->group(function () {
    Route::get('/dashboard/admin', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/dashboard/admin/turnamen', [AdminTournamentController::class, 'index'])->name('admin.tournaments');
    Route::get('/dashboard/admin/turnamen/{id}', [AdminTournamentController::class, 'show'])->name('admin.turnamen-detail');
    Route::post('/dashboard/admin/turnamen/{id}/verifikasi', [AdminTournamentController::class, 'verify'])->name('admin.verifikasi-turnamen');

    Route::get('/dashboard/admin/user', [AdminUserController::class, 'index'])->name('admin.users');
    Route::get('/dashboard/admin/aktivitas', [AdminActivityController::class, 'index'])->name('admin.activity');
    Route::get('/dashboard/admin/laporan', [AdminReportController::class, 'index'])->name('admin.laporan');
    Route::get('/dashboard/admin/pengaturan', [AdminSettingsController::class, 'index'])->name('admin.settings');

    Route::post('/dashboard/admin/pencairan/{id}/cairkan', [AdminPayoutController::class, 'release'])->name('admin.cairkan-pencairan');
});
