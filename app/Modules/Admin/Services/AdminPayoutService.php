<?php

namespace App\Modules\Admin\Services;

use App\Modules\Authentication\Models\User;
use App\Modules\Notifications\Services\NotificationService;
use App\Modules\Payments\Models\EscrowTransaction;
use Illuminate\Support\Facades\DB;

/**
 * Menangani pencairan hadiah escrow oleh admin.
 */
class AdminPayoutService
{
    public function __construct(
        private NotificationService $notifications,
    ) {}

    /**
     * Menandai transaksi hadiah sebagai released dan memberi notifikasi penyelenggara.
     * Mengembalikan pesan error bila transaksi tidak valid atau sudah dicairkan.
     */
    public function release(int $id): ?string
    {
        $transaction = EscrowTransaction::findOrFail($id);

        if ($transaction->type !== 'prize') {
            return 'Transaksi ini bukan pencairan hadiah.';
        }

        if ($transaction->status === 'released') {
            return 'Hadiah sudah pernah dicairkan.';
        }

        DB::transaction(function () use ($transaction) {
            $transaction->update([
                'status' => 'released',
                'processed_at' => now(),
            ]);

            if ($transaction->tournament_id) {
                User::where('role', 'organizer')->pluck('id')->each(function ($userId) use ($transaction) {
                    $this->notifications->create([
                        'user_id' => $userId,
                        'title' => 'Hadiah dicairkan',
                        'message' => $transaction->description ?: 'Hadiah turnamen berhasil dicairkan.',
                    ]);
                });
            }
        });

        return null;
    }
}
