<?php

namespace App\Modules\Admin\Controllers;

use App\Http\Controllers\Controller;

/**
 * Menampilkan halaman pengaturan admin.
 */
class AdminSettingsController extends Controller
{
    /**
     * Menampilkan halaman pengaturan platform untuk admin.
     */
    public function index()
    {
        return view('superadmin.settings.index');
    }
}
