<?php

namespace App\Modules\PublicPages\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Games\Services\GameCatalog;

/**
 * Menangani halaman informasi statis publik seperti halaman Tentang.
 */
class PublicPageController extends Controller
{
    /**
     * Menampilkan halaman Tentang ArenaHub beserta daftar game.
     */
    public function about()
    {
        return view('pages.public.tentang', [
            'games' => GameCatalog::all(),
        ]);
    }
}
