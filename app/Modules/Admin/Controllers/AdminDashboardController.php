<?php

namespace App\Modules\Admin\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Services\AdminDashboardService;

class AdminDashboardController extends Controller
{
    public function __construct(
        private AdminDashboardService $dashboardService,
    ) {}

    
    public function index()
    {
        return view('superadmin.dashboard.index', [
            'data' => $this->dashboardService->dashboardData(),
        ]);
    }
}
//"Pada method index() di AdminDashboardController, Controller memanggil Service melalui method dashboardData()
//  untuk mengambil dan mengolah data yang dibutuhkan Dashboard. 
// Kemudian, Controller menampilkan halaman superadmin.dashboard.index 
// dengan membawa hasil data dari Service melalui variable $data."