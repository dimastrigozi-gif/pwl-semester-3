<?php

namespace App\Modules\Matches\Services;

use App\Modules\Matches\Models\TournamentMatch;
use App\Modules\Notifications\Services\NotificationService;
use App\Modules\Payments\Models\EscrowTransaction;
use App\Modules\Registrations\Models\Registration;
use Illuminate\Support\Facades\DB;

/**
 * Logika bisnis pertandingan: penyimpanan room dan laporan pemenang.
 * Laporan pemenang memperbarui bracket, membuat transaksi hadiah final,
 * dan mengirim notifikasi ke peserta turnamen.
 */
class MatchService
{
    public function __construct(
        private NotificationService $notifications,
    ) {}

    /**
     * Menyimpan Room ID dan password pertandingan.
     */
    public function saveRoom(TournamentMatch $match, array $data): void
    {
        $match->update($data);
    }

    /**
     * Melaporkan pemenang pertandingan.
     * Mengembalikan pesan error jika laporan tidak valid, atau null bila berhasil.
     */
    public function reportWinner(TournamentMatch $match, int $winnerId): ?string
    {
        if ($match->winner_id) {
            return 'Hasil pertandingan ini sudah dilaporkan.';
        }

        if (! in_array($winnerId, [$match->team1_id, $match->team2_id], true)) {
            return 'Pemenang tidak valid untuk pertandingan ini.';
        }

        $loserId = $winnerId === $match->team1_id ? $match->team2_id : $match->team1_id;

        DB::transaction(function () use ($match, $winnerId, $loserId) {
            $match->update([
                'winner_id' => $winnerId,
                'loser_id' => $loserId,
                'status' => 'played',
                'played_at' => now(),
            ]);

            if ($match->next_winner_match_id) {
                $next = TournamentMatch::find($match->next_winner_match_id);

                if ($next) {
                    $next->update([
                        $match->next_winner_slot === 0 ? 'team1_id' : 'team2_id' => $winnerId,
                    ]);
                }
            }

            if ($match->next_loser_match_id && $loserId) {
                $next = TournamentMatch::find($match->next_loser_match_id);

                if ($next) {
                    $next->update([
                        $match->next_loser_slot === 0 ? 'team1_id' : 'team2_id' => $loserId,
                    ]);
                }
            }

            if ($match->bracket === 'final') {
                $match->tournament->update(['status' => 'selesai']);

                EscrowTransaction::firstOrCreate([
                    'tournament_id' => $match->tournament_id,
                    'type' => 'prize',
                ], [
                    'amount' => $match->tournament->pool_prize,
                    'status' => 'pending',
                    'description' => 'Pencairan hadiah juara '.$match->tournament->title,
                    'created_by' => 'Organizer',
                ]);
            }

            $userIds = Registration::where('tournament_id', $match->tournament_id)
                ->whereNotNull('user_id')
                ->pluck('user_id')
                ->unique();

            foreach ($userIds as $userId) {
                $this->notifications->create([
                    'user_id' => $userId,
                    'title' => 'Hasil pertandingan tersedia',
                    'message' => 'Hasil match '.$match->bracket.' ronde '.$match->round.' pada '.$match->tournament->title.' sudah diperbarui.',
                ]);
            }
        });

        return null;
    }
}
