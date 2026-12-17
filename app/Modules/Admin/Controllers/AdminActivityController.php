<?php

namespace App\Modules\Admin\Controllers;

use App\Http\Controllers\Controller;

/**
 * Menampilkan halaman aktivitas global admin.
 */
class AdminActivityController extends Controller
{
    /**
     * Menampilkan halaman jejak aktivitas platform.
     */
    public function index()
    {
        return view('superadmin.activities.index');
    }
}
