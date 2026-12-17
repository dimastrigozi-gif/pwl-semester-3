<?php

namespace App\Modules\Organizers\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Games\Services\GameCatalog;
use App\Modules\Organizers\Requests\StoreTournamentRequest;
use App\Modules\Organizers\Requests\SubmitTournamentPaymentRequest;
use App\Modules\Tournaments\Models\Tournament;
use App\Modules\Tournaments\Services\TournamentService;

/**
 * Menangani pembuatan, pengajuan pembayaran, dan memulai turnamen oleh penyelenggara.
 */
class OrganizerTournamentController extends Controller
{
    public function __construct(
        private TournamentService $tournamentService,
    ) {}

    /**
     * Menampilkan form pembuatan turnamen.
     */
    public function create()
    {
        return view('organizer.tournaments.create', [
            'games' => GameCatalog::all(),
        ]);
    }

    /**
     * Menyimpan turnamen yang diajukan tanpa membuat transaksi platform fee.
     */
    public function store(StoreTournamentRequest $request)
    {
        $this->tournamentService->createFromOrganizer(
            $request->validated(),
            $request->user(),
            $request->file('custom_banner_reference')
        );

        return redirect()->route('organizer.turnamen-saya')
            ->with('success', 'Turnamen diajukan dan menunggu verifikasi admin.');
    }

    /**
     * Menyimpan turnamen beserta transaksi biaya platform lalu menampilkan status pembayaran.
     */
    public function statusPembayaran(SubmitTournamentPaymentRequest $request)
    {
        $data = $request->validated();

        $tournament = $this->tournamentService->createFromOrganizer(
            $data,
            $request->user(),
            $request->file('custom_banner_reference'),
            true
        );

        $paketLabel = [
            'reguler' => 'Reguler',
            'promosi' => 'Promosi',
            'premium' => 'Premium',
        ][$data['paket'] ?? 'reguler'];

        return view('organizer.tournaments.payment-status', [
            'title' => $tournament->title,
            'gameName' => GameCatalog::label($data['game']),
            'paketLabel' => $paketLabel,
            'quota' => (int) $data['quota'],
            'platformFee' => $tournament->platform_fee,
        ]);
    }

    /**
     * Mengubah status turnamen menjadi berjalan setelah syarat terpenuhi.
     */
    public function start($id)
    {
        $tournament = Tournament::findOrFail($id);
        $error = $this->tournamentService->start($tournament);

        if ($error) {
            return back()->with('error', $error);
        }

        return redirect()->route('organizer.bracket', $tournament->id)
            ->with('success', 'Turnamen berhasil diubah ke status Berjalan.');
    }
}
