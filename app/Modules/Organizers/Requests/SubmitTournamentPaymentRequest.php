<?php

namespace App\Modules\Organizers\Requests;

/**
 * Validasi pengajuan turnamen beserta metode pembayaran biaya platform.
 */
class SubmitTournamentPaymentRequest extends StoreTournamentRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'platform_payment_method' => 'required|in:qris,bank_transfer',
        ]);
    }
}
