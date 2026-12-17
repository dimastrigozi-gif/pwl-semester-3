<?php

namespace App\Modules\Participants\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Participants\Services\ParticipantDashboardService;
use Illuminate\Http\Request;

/**
 * Menangani dashboard area peserta dan hub dashboard pengguna login.
 */
class ParticipantDashboardController extends Controller
{
    public function __construct(
        private ParticipantDashboardService $dashboardService,
    ) {}

    /**
     * Menampilkan hub dashboard umum untuk pengguna yang sudah login.
     */
    public function dashboardUser()
    {
        return view('participant.dashboard.hub');
    }

    /**
     * Menampilkan dashboard utama peserta berisi data pendaftaran dan pertandingan.
     */
    public function dashboardPeserta(Request $request)
    {
        $data = $this->dashboardService->dashboardData($request->user());

        return view('participant.dashboard.index', [
            'data' => $data,
        ]);
    }

    /**
     * Mengarahkan alias /dashboard/peserta ke halaman profil peserta.
     */
    public function dashboardEntry()
    {
        return redirect()->route('profil');
    }
}
