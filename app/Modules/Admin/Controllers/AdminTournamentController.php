<?php

namespace App\Modules\Admin\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Services\AdminTournamentService;

/**
 * Menangani daftar, detail, dan verifikasi turnamen oleh admin.
 */
class AdminTournamentController extends Controller
{
    public function __construct(
        private AdminTournamentService $tournamentService,
    ) {}

    /**
     * Menampilkan halaman daftar turnamen admin.
     */
    public function index()
    {
        return view('superadmin.tournaments.index');
    }

    /**
     * Menampilkan halaman detail turnamen admin.
     */
    public function show($id)
    {
        return view('superadmin.tournaments.show', [
            'id' => (int) $id,
        ]);
    }

    /**
     * Memverifikasi turnamen dan mengubah statusnya menjadi Mencari Peserta.
     */
    public function verify($id)
    {
        $tournament = $this->tournamentService->verify((int) $id);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Pembayaran turnamen "'.$tournament->title.'" berhasil diverifikasi. Status diubah menjadi Mencari Peserta.');
    }
}
