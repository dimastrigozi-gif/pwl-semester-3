<?php

namespace App\Modules\Participants\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Registrations\Requests\StoreRegistrationRequest;
use App\Modules\Registrations\Services\RegistrationService;
use App\Modules\Tournaments\Models\Tournament;
use App\Modules\Tournaments\Services\TournamentCatalogService;

/**
 * Menangani form dan proses pendaftaran turnamen dari sisi peserta.
 * Aturan bisnis pendaftaran tetap dijalankan oleh domain Registrations.
 */
class ParticipantRegistrationController extends Controller
{
    public function __construct(
        private RegistrationService $registrationService,
        private TournamentCatalogService $catalog,
    ) {}

    /**
     * Menampilkan form pendaftaran turnamen.
     */
    public function create($id)
    {
        $tournament = $this->catalog->findPublicTournament((int) $id);

        if (! $tournament) {
            abort(404);
        }

        return view('participant.registrations.create', [
            't' => $tournament,
        ]);
    }

    /**
     * Menyimpan pendaftaran peserta ke turnamen.
     */
    public function store(StoreRegistrationRequest $request, $id)
    {
        $tournament = Tournament::findOrFail($id);

        $this->registrationService->create(
            $request->user(),
            $tournament,
            $request->validated(),
            (string) $request->input('whatsapp', '-')
        );

        return redirect()->route('detail-turnamen', $tournament->id)
            ->with('success', 'Pendaftaran Berhasil! Pembayaran Anda telah dikonfirmasi. Silakan pantau halaman ini untuk menunggu bracket pertandingan dibuka.');
    }
}
