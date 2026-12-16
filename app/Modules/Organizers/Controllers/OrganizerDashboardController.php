<?php

namespace App\Modules\Organizers\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Organizers\Services\OrganizerDashboardService;

/**
 * Menangani halaman dashboard dan daftar turnamen penyelenggara.
 */
class OrganizerDashboardController extends Controller
{
    public function __construct(
        private OrganizerDashboardService $dashboardService,
    ) {}

    /**
     * Menampilkan dashboard penyelenggara dengan statistik turnamen.
     */
    public function dashboard()
    {
        return view('pages.organizer.dashboard', $this->dashboardService->dashboardData());
    }

    /**
     * Menampilkan daftar turnamen milik penyelenggara.
     */
    public function turnamenSaya()
    {
        return view('pages.organizer.turnamen-saya', [
            'turnamen' => $this->dashboardService->tournaments(),
        ]);
    }
}
