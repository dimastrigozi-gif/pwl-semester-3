<?php

namespace App\Modules\Participants\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Payments\Requests\ProcessPaymentRequest;
use App\Modules\Payments\Services\PaymentService;
use App\Modules\Registrations\Models\Registration;
use App\Modules\Tournaments\Services\TournamentCatalogService;
use Illuminate\Http\Request;

/**
 * Menangani halaman dan proses pembayaran pendaftaran dari sisi peserta.
 * Proses escrow dan perubahan status dijalankan oleh domain Payments.
 */
class ParticipantPaymentController extends Controller
{
    public function __construct(
        private PaymentService $paymentService,
        private TournamentCatalogService $catalog,
    ) {}

    /**
     * Menampilkan halaman pembayaran turnamen beserta data pendaftaran terkait.
     */
    public function show(Request $request, $id)
    {
        $tournament = $this->catalog->findPublicTournament((int) $id);

        if (! $tournament) {
            abort(404);
        }

        $registration = null;

        if ($request->query('reg')) {
            $registration = Registration::where('tournament_id', (int) $id)
                ->where('id', (int) $request->query('reg'))
                ->first();
        }

        return view('participant.payments.create', [
            't' => $tournament,
            'registration' => $registration,
        ]);
    }

    /**
     * Memproses pembayaran pendaftaran dan mengunci dana ke escrow.
     */
    public function process(ProcessPaymentRequest $request, $id)
    {
        $data = $request->validated();

        $registration = Registration::with('tournament')
            ->where('tournament_id', (int) $id)
            ->findOrFail($data['registration_id']);

        if (! $this->paymentService->markPaid($registration)) {
            return redirect()->route('detail-turnamen', $id)
                ->with('success', 'Pembayaran sudah tercatat sebelumnya.');
        }

        return redirect()->route('detail-turnamen', $id)
            ->with('success', 'Pembayaran berhasil. Slot tim kamu sudah terkunci di escrow.');
    }
}
