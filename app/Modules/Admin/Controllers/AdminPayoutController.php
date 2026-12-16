<?php

namespace App\Modules\Admin\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Services\AdminPayoutService;

/**
 * Menangani pencairan hadiah escrow oleh admin.
 */
class AdminPayoutController extends Controller
{
    public function __construct(
        private AdminPayoutService $payoutService,
    ) {}

    /**
     * Mencairkan transaksi hadiah escrow.
     */
    public function release($id)
    {
        $error = $this->payoutService->release((int) $id);

        if ($error) {
            return back()->with('error', $error);
        }

        return redirect()->route('admin.dashboard')
            ->with('success', 'Hadiah escrow berhasil dicairkan ke e-wallet juara.');
    }
}
