<?php

namespace App\Modules\Organizers\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Matches\Services\BracketService;
use App\Modules\Tournaments\Models\Tournament;

/**
 * Menangani tampilan bracket dan proses pengacakan bracket oleh penyelenggara.
 */
class OrganizerBracketController extends Controller
{
    public function __construct(
        private BracketService $bracketService,
    ) {}

    /**
     * Menampilkan bracket turnamen beserta daftar tim peserta.
     */
    public function show($id)
    {
        $tournament = Tournament::with(['teams', 'matches'])->findOrFail($id);

        return view('organizer.brackets.show', [
            'tournament' => $tournament,
            'teams' => $tournament->teams->keyBy('id'),
            'matches' => $tournament->matches->sortBy([['bracket', 'asc'], ['round', 'asc'], ['match_number', 'asc']])->values(),
        ]);
    }

    /**
     * Mengacak dan menyimpan bracket double elimination untuk turnamen.
     */
    public function generate($id)
    {
        $tournament = Tournament::with('teams')->findOrFail($id);
        $result = $this->bracketService->generateForTournament($tournament);

        if ($result['error']) {
            return back()->with('error', $result['error']);
        }

        return redirect()->route('organizer.bracket', $tournament->id)
            ->with('success', $result['message']);
    }
}
