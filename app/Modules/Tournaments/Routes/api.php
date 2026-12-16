<?php

use App\Modules\Tournaments\Controllers\TournamentApiController;
use Illuminate\Support\Facades\Route;

Route::get('/tournaments', [TournamentApiController::class, 'index']);
Route::get('/tournaments/{id}', [TournamentApiController::class, 'show']);
