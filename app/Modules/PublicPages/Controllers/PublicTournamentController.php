<?php

namespace App\Modules\PublicPages\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Tournaments\Services\StaticTournamentCatalogService;
use App\Modules\Tournaments\Services\TournamentCatalogService;
use Illuminate\Http\Request;

/**
 * Menangani halaman publik terkait turnamen: daftar, pencarian, dan detail.
 * Data dinamis diambil dari domain Tournaments; data demo diambil dari katalog statis.
 */
class PublicTournamentController extends Controller
{
    public function __construct(
        private TournamentCatalogService $catalog,
        private StaticTournamentCatalogService $staticCatalog,
    ) {}

    /**
     * Menampilkan daftar turnamen publik dengan filter game.
     */
    public function index(Request $request)
    {
        $game = $request->query('game', 'all');

        return view('pages.public.tournaments.index', $this->catalog->indexPayload($game));
    }

    /**
     * Menampilkan hasil pencarian turnamen berdasarkan kata kunci, game, dan tanggal.
     */
    public function search(Request $request)
    {
        $keyword = $request->query('q', '');
        $game = $request->query('game', '');
        $tanggal = $request->query('tanggal', '');

        return view('pages.public.cari-turnamen', $this->catalog->searchPayload($keyword, $game, $tanggal));
    }

    /**
     * Menampilkan detail turnamen berbasis ID dari database.
     */
    public function show($id)
    {
        $tournament = $this->catalog->findPublicTournament((int) $id);

        if (! $tournament) {
            abort(404);
        }

        $isRegistered = auth()->check()
            ? \App\Modules\Registrations\Models\Registration::where('tournament_id', (int) $id)
                ->where('user_id', auth()->id())
                ->exists()
            : false;

        return view('pages.public.detail-turnamen', [
            't' => $tournament,
            'participants' => $this->catalog->participants((int) $id),
            'isRegistered' => $isRegistered,
        ]);
    }

    /**
     * Menampilkan detail turnamen premium/demo berbasis slug statis.
     */
    public function premiumShow(string $slug)
    {
        $tournament = $this->staticCatalog->findPremium($slug);

        abort_unless($tournament !== null, 404);

        return view('pages.public.detail-turnamen', [
            't' => $tournament,
            'participants' => $tournament['participants_list'] ?? [],
        ]);
    }

    /**
     * Menampilkan placeholder detail turnamen demo/promosi untuk section spotlight.
     */
    public function spotlightShow(string $slug)
    {
        $tournament = $this->staticCatalog->findSpotlight($slug);

        abort_unless($tournament !== null, 404);

        return view('pages.public.tournaments.show', ['t' => $tournament]);
    }
}
