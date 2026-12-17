<?php

use Illuminate\Support\Facades\Route;

require __DIR__.'/../app/Modules/PublicPages/Routes/web.php';
require __DIR__.'/../app/Modules/Authentication/Routes/web.php';
require __DIR__.'/../app/Modules/Participants/Routes/web.php';
require __DIR__.'/../app/Modules/Registrations/Routes/web.php';
require __DIR__.'/../app/Modules/Payments/Routes/web.php';
require __DIR__.'/../app/Modules/Admin/Routes/web.php';
require __DIR__.'/../app/Modules/Organizers/Routes/web.php';
require __DIR__.'/../app/Modules/Matches/Routes/web.php';

// Halaman 404 untuk alamat yang tidak tersedia
Route::fallback(function () {
    return response()->view('public.errors.404', [], 404);
});
