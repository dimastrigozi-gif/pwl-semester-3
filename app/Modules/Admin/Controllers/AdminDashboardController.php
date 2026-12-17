<?php

namespace App\Modules\Admin\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Services\AdminDashboardService;

/**
 * Menampilkan dashboard utama admin.
 */
class AdminDashboardController extends Controller
{
    public function __construct(
        private AdminDashboardService $dashboardService,
    ) {}

    /**
     * Menampilkan ringkasan escrow, pencairan, komisi, dan turnamen.
     */
    public function index()
    {
        return view('superadmin.dashboard.index', [
            'data' => $this->dashboardService->dashboardData(),
        ]);
    }
}
