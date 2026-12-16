<?php

use App\Modules\Authentication\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// auto-login super admin untuk demo (buka URL langsung di browser)
Route::get('/masuk-superadmin', [AuthController::class, 'autoLoginSuperAdmin'])->name('superadmin.autologin');
Route::get('/login', [AuthController::class, 'loginEntry'])->name('login');

// auth sederhana (session manual, TODO: ganti Auth Laravel nanti)
Route::get('/signin', [AuthController::class, 'signInForm'])->name('signin');
Route::post('/signin', [AuthController::class, 'signIn']);
Route::get('/signup', [AuthController::class, 'signUpForm'])->name('signup');
Route::post('/signup', [AuthController::class, 'signUp']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
