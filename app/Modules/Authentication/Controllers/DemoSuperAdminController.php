<?php

namespace App\Modules\Authentication\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Authentication\Services\AuthService;
use Illuminate\Http\Request;

/**
 * Menangani auto-login Super Admin untuk kebutuhan demo.
 */
class DemoSuperAdminController extends Controller
{
    public function __construct(
        private AuthService $authService,
    ) {}

    /**
     * Login otomatis sebagai Super Admin lalu buka dashboard admin.
     */
    public function autoLoginSuperAdmin(Request $request)
    {
        $this->authService->findOrCreateSuperAdmin($request);

        return redirect()->route('admin.dashboard');
    }
}
