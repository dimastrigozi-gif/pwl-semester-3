<?php

namespace App\Modules\Admin\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Services\AdminUserService;

/**
 * Menampilkan halaman manajemen pengguna admin.
 */
class AdminUserController extends Controller
{
    public function __construct(
        private AdminUserService $userService,
    ) {}

    /**
     * Menampilkan daftar seluruh pengguna ArenaHub.
     */
    public function index()
    {
        return view('superadmin.users.index', [
            'users' => $this->userService->users(),
        ]);
    }
}
