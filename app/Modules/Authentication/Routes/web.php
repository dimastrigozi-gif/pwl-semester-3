<?php

use App\Modules\Authentication\Controllers\AuthController;
use App\Modules\Authentication\Controllers\DemoSuperAdminController;
use App\Modules\Authentication\Controllers\SignUpController;
use Illuminate\Support\Facades\Route;

// Auto-login super admin untuk demo (buka URL langsung di browser)
Route::get('/masuk-superadmin', [DemoSuperAdminController::class, 'autoLoginSuperAdmin'])->name('superadmin.autologin');
Route::get('/login', [AuthController::class, 'loginEntry'])->name('login');

// Login, registrasi, dan logout
Route::get('/signin', [AuthController::class, 'signInForm'])->name('signin');
Route::post('/signin', [AuthController::class, 'signIn']);
Route::get('/signup', [SignUpController::class, 'signUpForm'])->name('signup');
Route::post('/signup', [SignUpController::class, 'signUp']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
