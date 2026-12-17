<?php

namespace App\Modules\Participants\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Tournaments\Services\TournamentCatalogService;

/**
 * Menangani halaman turnamen dan jadwal yang dilihat peserta.
 */
class ParticipantTournamentController extends Controller
{
    public function __construct(
        private TournamentCatalogService $catalog,
    ) {}

    /**
     * Menampilkan daftar turnamen yang diikuti peserta.
     */
    public function turnamenSaya()
    {
        $turnamen = [
            ['title' => 'Valorant Campus Clash', 'game' => 'Valorant', 'date' => '18 November 2026', 'status' => 'Selesai', 'placement' => 'Juara 2'],
            ['title' => 'MLBB Campus Championship', 'game' => 'Mobile Legends', 'date' => '26 November 2026', 'status' => 'Terdaftar', 'placement' => '-'],
            ['title' => 'eFootball Pro League', 'game' => 'eFootball', 'date' => '28 November 2026', 'status' => 'Menunggu Verifikasi', 'placement' => '-'],
        ];

        return view('participant.tournaments.index', [
            'turnamen' => $turnamen,
        ]);
    }

    /**
     * Menampilkan jadwal babak penyisihan dari turnamen publik yang belum selesai.
     */
    public function jadwal()
    {
        $jadwal = collect($this->catalog->publicTournaments())
            ->where('status', '!=', 'selesai')
            ->map(function ($tournament) {
                return [
                    'title' => $tournament['title'],
                    'game' => $tournament['game'],
                    'date' => $tournament['date_label'],
                    'time' => $tournament['time'],
                    'round' => 'Babak Penyisihan',
                ];
            })
            ->values()
            ->all();

        return view('participant.tournaments.schedule', [
            'jadwal' => $jadwal,
        ]);
    }
}
