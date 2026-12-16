<?php

namespace App\Modules\Admin\Services;

use App\Modules\Authentication\Models\User;
use App\Modules\Notifications\Services\NotificationService;
use App\Modules\Payments\Models\EscrowTransaction;
use App\Modules\Tournaments\Models\Tournament;
use Illuminate\Support\Facades\DB;

/**
 * Menangani verifikasi turnamen oleh admin.
 * Verifikasi mengubah status turnamen, melunasi biaya platform,
 * dan mengirim notifikasi ke penyelenggara.
 */
class AdminTournamentService
{
    public function __construct(
        private NotificationService $notifications,
    ) {}

    /**
     * Memverifikasi turnamen yang menunggu verifikasi.
     */
    public function verify(int $id): Tournament
    {
        $tournament = Tournament::findOrFail($id);
        $admin = auth()->user();

        DB::transaction(function () use ($tournament, $admin) {
            $tournament->update([
                'status' => 'mencari_peserta',
                'verified_by' => $admin?->name ?? 'Super Admin',
                'verified_at' => now(),
            ]);

            EscrowTransaction::where('tournament_id', $tournament->id)
                ->where('type', 'platform_fee')
                ->where('status', 'pending')
                ->update([
                    'status' => 'paid',
                    'processed_at' => now(),
                ]);

            User::where('role', 'organizer')->pluck('id')->each(function ($userId) use ($tournament) {
                $this->notifications->create([
                    'user_id' => $userId,
                    'title' => 'Pengajuan disetujui',
                    'message' => 'Turnamen "'.$tournament->title.'" disetujui admin dan statusnya menjadi Mencari Peserta.',
                    'audience' => 'penyelenggara',
                    'recipient_email' => $tournament->organizer_email,
                    'tournament_id' => $tournament->id,
                ]);
            });
        });

        return $tournament;
    }
}
