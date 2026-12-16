<?php

namespace App\Modules\Matches\Services;

use App\Modules\Matches\Models\TournamentMatch;
use App\Modules\Tournaments\Models\Tournament;
use Illuminate\Support\Facades\DB;

/**
 * Layanan pembuatan bracket double elimination turnamen.
 * Menyusun pertandingan upper bracket, lower bracket, dan grand final.
 */
class BracketService
{
    /**
     * Memvalidasi syarat turnamen lalu mengacak dan menyimpan bracket.
     * Mengembalikan array ['error' => ?string, 'message' => string].
     */
    public function generateForTournament(Tournament $tournament): array
    {
        if ($tournament->status !== 'mencari_peserta') {
            return ['error' => 'Bracket hanya bisa diacak saat status Mencari Peserta.', 'message' => ''];
        }

        $paidCount = $tournament->paidRegistrations()->count();

        if ($paidCount < $tournament->quota) {
            return ['error' => 'Kuota peserta belum penuh.', 'message' => ''];
        }

        if ($tournament->matches()->exists()) {
            return ['error' => null, 'message' => 'Bracket sudah pernah diacak dan disimpan.'];
        }

        if (! in_array($tournament->quota, [8, 16], true)) {
            return ['error' => 'Bracket hanya mendukung 8 atau 16 tim.', 'message' => ''];
        }

        $teamIds = $tournament->teams->pluck('id')->shuffle()->values()->all();
        $teamIds = array_slice($teamIds, 0, $tournament->quota);

        if (count($teamIds) < $tournament->quota) {
            return ['error' => 'Jumlah tim belum sesuai kuota bracket.', 'message' => ''];
        }

        DB::transaction(function () use ($tournament, $teamIds) {
            $this->buildDoubleElimination($tournament, $teamIds);

            $tournament->update([
                'bracket_generated_at' => now(),
            ]);
        });

        return ['error' => null, 'message' => 'Bracket berhasil diacak dan disimpan.'];
    }

    /**
     * Membangun seluruh pertandingan bracket double elimination untuk daftar tim.
     */
    public function buildDoubleElimination(Tournament $tournament, array $teamIds): void
    {
        $n = count($teamIds);
        $upperRounds = (int) log($n, 2);

        $create = function (string $bracket, int $round, int $number, ?int $team1 = null, ?int $team2 = null) use ($tournament) {
            return TournamentMatch::create([
                'tournament_id' => $tournament->id,
                'bracket' => $bracket,
                'round' => $round,
                'match_number' => $number,
                'team1_id' => $team1,
                'team2_id' => $team2,
                'status' => 'scheduled',
            ]);
        };

        $upper = [];

        for ($round = 1; $round <= $upperRounds; $round++) {
            $count = (int) ($n / (2 ** $round));

            for ($m = 0; $m < $count; $m++) {
                $team1 = $round === 1 ? $teamIds[$m * 2] : null;
                $team2 = $round === 1 ? $teamIds[$m * 2 + 1] : null;

                $upper[$round][$m] = $create('upper', $round, $m + 1, $team1, $team2);
            }
        }

        for ($round = 1; $round < $upperRounds; $round++) {
            foreach ($upper[$round] as $m => $match) {
                $next = $upper[$round + 1][(int) floor($m / 2)];
                $match->update([
                    'next_winner_match_id' => $next->id,
                    'next_winner_slot' => $m % 2,
                ]);
            }
        }

        $lowerPrev = [];
        $lowerRound = 1;

        $l1Count = (int) ($n / 4);

        for ($i = 0; $i < $l1Count; $i++) {
            $match = $create('lower', 1, $i + 1);

            $upper[1][$i * 2]->update([
                'next_loser_match_id' => $match->id,
                'next_loser_slot' => 0,
            ]);
            $upper[1][$i * 2 + 1]->update([
                'next_loser_match_id' => $match->id,
                'next_loser_slot' => 1,
            ]);

            $lowerPrev[] = $match;
        }

        $lowerRound = 2;

        for ($round = 2; $round <= $upperRounds - 1; $round++) {
            if ($round === 2) {
                $count = (int) ($n / 4);
                $next = [];

                for ($i = 0; $i < $count; $i++) {
                    $match = $create('lower', $lowerRound, $i + 1);

                    $upper[2][$i]->update([
                        'next_loser_match_id' => $match->id,
                        'next_loser_slot' => 0,
                    ]);
                    $lowerPrev[$i]->update([
                        'next_winner_match_id' => $match->id,
                        'next_winner_slot' => 1,
                    ]);

                    $next[] = $match;
                }

                $lowerPrev = $next;
                $lowerRound++;
            } else {
                $next = [];
                $count = (int) (count($lowerPrev) / 2);

                for ($i = 0; $i < $count; $i++) {
                    $match = $create('lower', $lowerRound, $i + 1);

                    $lowerPrev[$i * 2]->update([
                        'next_winner_match_id' => $match->id,
                        'next_winner_slot' => 0,
                    ]);
                    $lowerPrev[$i * 2 + 1]->update([
                        'next_winner_match_id' => $match->id,
                        'next_winner_slot' => 1,
                    ]);

                    $next[] = $match;
                }

                $lowerPrev = $next;
                $lowerRound++;

                $dropCount = (int) ($n / (2 ** $round));
                $drop = [];

                for ($i = 0; $i < $dropCount; $i++) {
                    $match = $create('lower', $lowerRound, $i + 1);

                    $upper[$round][$i]->update([
                        'next_loser_match_id' => $match->id,
                        'next_loser_slot' => 0,
                    ]);
                    $lowerPrev[$i]->update([
                        'next_winner_match_id' => $match->id,
                        'next_winner_slot' => 1,
                    ]);

                    $drop[] = $match;
                }

                $lowerPrev = $drop;
                $lowerRound++;
            }
        }

        while (count($lowerPrev) > 1) {
            $next = [];
            $count = (int) (count($lowerPrev) / 2);

            for ($i = 0; $i < $count; $i++) {
                $match = $create('lower', $lowerRound, $i + 1);

                $lowerPrev[$i * 2]->update([
                    'next_winner_match_id' => $match->id,
                    'next_winner_slot' => 0,
                ]);
                $lowerPrev[$i * 2 + 1]->update([
                    'next_winner_match_id' => $match->id,
                    'next_winner_slot' => 1,
                ]);

                $next[] = $match;
            }

            $lowerPrev = $next;
            $lowerRound++;
        }

        $lowerFinalSource = $lowerPrev[0];

        $lowerFinal = $create('lower', $lowerRound, 1);

        $upper[$upperRounds][0]->update([
            'next_loser_match_id' => $lowerFinal->id,
            'next_loser_slot' => 0,
        ]);
        $lowerFinalSource->update([
            'next_winner_match_id' => $lowerFinal->id,
            'next_winner_slot' => 1,
        ]);

        $grandFinal = $create('final', 1, 1);

        $upper[$upperRounds][0]->update([
            'next_winner_match_id' => $grandFinal->id,
            'next_winner_slot' => 0,
        ]);
        $lowerFinal->update([
            'next_winner_match_id' => $grandFinal->id,
            'next_winner_slot' => 1,
        ]);
    }
}
