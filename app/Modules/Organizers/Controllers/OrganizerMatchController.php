<?php

namespace App\Modules\Organizers\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Matches\Models\TournamentMatch;
use App\Modules\Matches\Services\MatchService;
use App\Modules\Organizers\Requests\ReportWinnerRequest;
use App\Modules\Organizers\Requests\UpdateMatchRoomRequest;

/**
 * Menangani penyimpanan room dan laporan pemenang pertandingan oleh penyelenggara.
 * Logika bracket dan hasil pertandingan didelegasikan ke domain Matches.
 */
class OrganizerMatchController extends Controller
{
    public function __construct(
        private MatchService $matchService,
    ) {}

    /**
     * Menyimpan Room ID dan password pertandingan.
     */
    public function saveRoom(UpdateMatchRoomRequest $request, $match)
    {
        $match = TournamentMatch::findOrFail($match);
        $this->matchService->saveRoom($match, $request->validated());

        return back()->with('success', 'Room ID / Password disimpan.');
    }

    /**
     * Melaporkan pemenang pertandingan dan memperbarui bracket.
     */
    public function reportWinner(ReportWinnerRequest $request, $match)
    {
        $match = TournamentMatch::with('tournament')->findOrFail($match);
        $error = $this->matchService->reportWinner($match, (int) $request->validated('winner_id'));

        if ($error) {
            return back()->with('error', $error);
        }

        return back()->with('success', 'Pemenang dilaporkan dan bracket diperbarui.');
    }
}
