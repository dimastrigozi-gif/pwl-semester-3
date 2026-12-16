<?php

namespace App\Modules\Payments\Services;

use App\Modules\Notifications\Services\NotificationService;
use App\Modules\Payments\Models\EscrowTransaction;
use App\Modules\Registrations\Models\Registration;
use Illuminate\Support\Facades\DB;

/**
 * Logika bisnis pembayaran pendaftaran.
 * Mengubah status pendaftaran menjadi paid, mencatat dana ke escrow,
 * dan mengirim notifikasi ke peserta.
 */
class PaymentService
{
    public function __construct(
        private NotificationService $notifications,
    ) {}

    /**
     * Menandai pendaftaran sebagai sudah dibayar dan mengunci dana ke escrow.
     * Mengembalikan false jika pendaftaran sudah berstatus paid sebelumnya.
     */
    public function markPaid(Registration $registration): bool
    {
        if ($registration->status === 'paid') {
            return false;
        }

        DB::transaction(function () use ($registration) {
            $registration->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);

            EscrowTransaction::firstOrCreate([
                'registration_id' => $registration->id,
                'type' => 'registration',
            ], [
                'tournament_id' => $registration->tournament_id,
                'user_id' => $registration->user_id,
                'amount' => $registration->amount,
                'status' => 'held',
                'description' => 'Biaya pendaftaran '.$registration->team_name,
                'processed_at' => now(),
            ]);

            $this->notifications->create([
                'user_id' => $registration->user_id,
                'title' => 'Pembayaran berhasil',
                'message' => 'Pembayaran tim '.$registration->team_name.' untuk '.$registration->tournament->title.' berhasil masuk escrow.',
            ]);
        });

        return true;
    }
}
