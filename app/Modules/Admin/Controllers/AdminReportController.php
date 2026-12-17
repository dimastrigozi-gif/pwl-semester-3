<?php

namespace App\Modules\Admin\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Services\AdminReportService;

/**
 * Menampilkan laporan statistik admin.
 */
class AdminReportController extends Controller
{
    public function __construct(
        private AdminReportService $reportService,
    ) {}

    /**
     * Menampilkan halaman laporan dengan statistik global platform.
     */
    public function index()
    {
        return view('superadmin.reports.index', $this->reportService->reportData());
    }
}
