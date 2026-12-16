<?php

namespace App\Modules\PublicPages\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Tournaments\Services\TournamentCatalogService;

/**
 * Menangani halaman landing publik ArenaHub.
 * Seluruh data turnamen diambil dari layanan katalog domain Tournaments.
 */
class PublicHomeController extends Controller
{
    public function __construct(
        private TournamentCatalogService $catalog,
    ) {}

    /**
     * Menampilkan halaman utama berisi turnamen, statistik, dan spotlight.
     */
    public function home()
    {
        return view('pages.public.home', $this->catalog->homePayload());
    }
}
