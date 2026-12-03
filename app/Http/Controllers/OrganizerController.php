<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\EscrowTransaction;
use App\Models\Registration;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\TournamentMatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class OrganizerController extends Controller
{
    private function daftarGame(): array
    {
        return [
            ['id' => 'mlbb', 'name' => 'Mobile Legends'],
            ['id' => 'valorant', 'name' => 'Valorant'],
            ['id' => 'efootball', 'name' => 'eFootball'],
        ];
    }

    private function daftarTurnamenOrganizer(): array
    {
        $games = [
            'mlbb' => 'Mobile Legends',
            'valorant' => 'Valorant',
            'efootball' => 'eFootball',
        ];

        return Tournament::query()
            ->withCount(['registrations as paid_registrations_count' => fn ($q) => $q->where('status', 'paid')])
            ->latest()
            ->get()
            ->map(function (Tournament $t) use ($games) {
                return [
                    'id' => $t->id,
                    'title' => $t->title,
                    'game' => $games[$t->game] ?? $t->game,
                    'date' => $t->start_date ? $t->start_date->format('d M Y') : '-',
                    'status' => $t->status,
                    'participants' => $t->paid_registrations_count,
                    'quota' => $t->quota,
                    'package' => $t->package,
                    'pool_prize' => $t->pool_prize,
                ];
            })
            ->all();
    }

    public function dashboard()
    {
        $turnamen = $this->daftarTurnamenOrganizer();

        return view('pages.organizer.dashboard', [
            'turnamen' => $turnamen,
            'paket' => ['nama' => 'Pay per Tournament', 'aktif_sampai' => 'Tanpa langganan', 'koin' => 0],
            'stats' => [
                'total' => count($turnamen),
                'peserta' => array_sum(array_column($turnamen, 'participants')),
                'pendaftaran' => Registration::where('status', 'pending')->count(),
                'aktif' => count(array_filter($turnamen, fn ($t) => $t['status'] === 'berjalan')),
                'komisi' => (int) EscrowTransaction::where('type', 'platform_fee')->where('status', 'paid')->sum('amount'),
            ],
        ]);
    }

    public function turnamenSaya()
    {
        return view('pages.organizer.turnamen-saya', [
            'turnamen' => $this->daftarTurnamenOrganizer(),
        ]);
    }

    public function buatTurnamenForm()
    {
        return view('pages.organizer.buat-turnamen', [
            'games' => $this->daftarGame(),
        ]);
    }

    private function paketData(string $paket, int $quota): array
    {
        $pool = [
            'reguler' => [8 => 300000, 16 => 1500000],
            'promosi' => [8 => 600000, 16 => 1000000],
            'premium' => [8 => 1200000, 16 => 2000000],
        ][$paket][$quota] ?? 0;

        $fee = [
            'reguler' => 50000,
            'promosi' => 500000,
            'premium' => 2000000,
        ][$paket] ?? 50000;

        return [$pool, $fee];
    }

    private function base44Fields(array $data, $organizer): array
    {
        $pool = (int) $data['pool_prize'];
        $prize1 = (int) round($pool * 0.5);
        $prize2 = (int) round($pool * 0.3);

        return [
            'organizer_id' => $organizer?->id,
            'organizer_name' => $organizer?->name,
            'organizer_email' => $organizer?->email,
            'is_spotlight' => ($data['paket'] ?? 'reguler') !== 'reguler',
            'prize_1' => $prize1,
            'prize_2' => $prize2,
            'prize_mvp' => $pool - $prize1 - $prize2,
            'commission' => max(0, ((int) ($data['price'] ?? 0) * (int) $data['quota']) - $pool),
            'payout_account_type' => $data['payment_method'] ?? null,
            'payout_account_number' => $data['payment_account'] ?? null,
            'brochure_description' => $data['custom_banner_description'] ?? null,
            'design_reference_uri' => $data['custom_banner_reference'] ?? null,
        ];
    }

    private function validasiTurnamen(Request $request): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'custom_banner_description' => 'nullable|string',
            'custom_banner_reference' => 'nullable|file|image|max:2048',
            'game' => 'required|in:mlbb,valorant,efootball',
            'game_mode' => 'nullable|string|max:50',
            'bracket_format' => 'nullable|in:single_elimination,double_elimination',
            'quota' => 'required|in:8,16',
            'price' => 'nullable|integer|min:0',
            'start_date' => 'nullable|date',
            'payment_method' => 'required|in:dana,ovo,gopay,shopeepay,linkaja,bca,bri,bni,mandiri,bsi,cimb_niaga',
            'payment_account' => 'required|string|max:255',
            'paket' => 'nullable|in:reguler,promosi,premium',
        ]);

        $data['paket'] = $data['paket'] ?? 'reguler';
        $data['quota'] = (int) $data['quota'];
        [$data['pool_prize'], $data['platform_fee']] = $this->paketData($data['paket'], $data['quota']);

        if ($request->hasFile('custom_banner_reference')) {
            $data['custom_banner_reference'] = $request->file('custom_banner_reference')->store('custom-banners', 'public');
        } else {
            $data['custom_banner_reference'] = null;
        }

        return $data;
    }

    public function simpanTurnamen(Request $request)
    {
        $data = $this->validasiTurnamen($request);

        Tournament::create(array_merge([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'custom_banner_description' => $data['custom_banner_description'] ?? null,
            'custom_banner_reference' => $data['custom_banner_reference'] ?? null,
            'game' => $data['game'],
            'game_mode' => $data['game_mode'] ?? null,
            'bracket_format' => $data['bracket_format'] ?? 'double_elimination',
            'package' => $data['paket'],
            'quota' => $data['quota'],
            'price' => $data['price'] ?? 0,
            'platform_fee' => $data['platform_fee'],
            'start_date' => $data['start_date'] ?? now()->toDateString(),
            'pool_prize' => $data['pool_prize'],
            'payment_method' => $data['payment_method'],
            'payment_account' => $data['payment_account'],
            'status' => 'menunggu_verifikasi',
        ], $this->base44Fields($data, $request->user())));

        return redirect()->route('organizer.turnamen-saya')
            ->with('success', 'Turnamen diajukan dan menunggu verifikasi admin.');
    }

    public function statusPembayaran(Request $request)
    {
        $request->validate([
            'platform_payment_method' => 'required|in:qris,bank_transfer',
        ]);

        $data = $this->validasiTurnamen($request);

        $tournament = Tournament::create(array_merge([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'custom_banner_description' => $data['custom_banner_description'] ?? null,
            'custom_banner_reference' => $data['custom_banner_reference'] ?? null,
            'game' => $data['game'],
            'game_mode' => $data['game_mode'] ?? null,
            'bracket_format' => $data['bracket_format'] ?? 'double_elimination',
            'package' => $data['paket'],
            'quota' => $data['quota'],
            'price' => $data['price'] ?? 0,
            'platform_fee' => $data['platform_fee'],
            'start_date' => $data['start_date'] ?? now()->toDateString(),
            'pool_prize' => $data['pool_prize'],
            'payment_method' => $data['payment_method'],
            'payment_account' => $data['payment_account'],
            'status' => 'menunggu_verifikasi',
        ], $this->base44Fields($data, $request->user())));

        EscrowTransaction::create([
            'tournament_id' => $tournament->id,
            'type' => 'platform_fee',
            'amount' => $data['platform_fee'],
            'status' => 'pending',
            'description' => 'Biaya platform '.$tournament->title,
            'created_by' => $request->user()->name ?? 'Organizer',
            'reference' => 'AH-'.$tournament->id,
            'method' => $request->input('platform_payment_method'),
            'account_type' => $data['payment_method'],
            'account_number' => $data['payment_account'],
        ]);

        $gameName = 'Game';
        foreach ($this->daftarGame() as $game) {
            if ($game['id'] === $data['game']) {
                $gameName = $game['name'];
                break;
            }
        }

        $paketLabel = [
            'reguler' => 'Reguler',
            'promosi' => 'Promosi',
            'premium' => 'Premium',
        ][$data['paket']];

        return view('pages.organizer.status-pembayaran', [
            'title' => $tournament->title,
            'gameName' => $gameName,
            'paketLabel' => $paketLabel,
            'quota' => $data['quota'],
            'platformFee' => $data['platform_fee'],
        ]);
    }

    public function bracket($id)
    {
        $tournament = Tournament::with(['teams', 'matches'])->findOrFail($id);

        return view('pages.organizer.bracket', [
            'tournament' => $tournament,
            'teams' => $tournament->teams->keyBy('id'),
            'matches' => $tournament->matches->sortBy([['bracket', 'asc'], ['round', 'asc'], ['match_number', 'asc']])->values(),
        ]);
    }

    public function generateBracket($id)
    {
        $tournament = Tournament::with('teams')->findOrFail($id);

        if ($tournament->status !== 'mencari_peserta') {
            return back()->with('error', 'Bracket hanya bisa diacak saat status Mencari Peserta.');
        }

        $paidCount = $tournament->paidRegistrations()->count();

        if ($paidCount < $tournament->quota) {
            return back()->with('error', 'Kuota peserta belum penuh.');
        }

        if ($tournament->matches()->exists()) {
            return redirect()->route('organizer.bracket', $tournament->id)
                ->with('success', 'Bracket sudah pernah diacak dan disimpan.');
        }

        if (! in_array($tournament->quota, [8, 16], true)) {
            return back()->with('error', 'Bracket hanya mendukung 8 atau 16 tim.');
        }

        $teamIds = $tournament->teams->pluck('id')->shuffle()->values()->all();
        $teamIds = array_slice($teamIds, 0, $tournament->quota);

        if (count($teamIds) < $tournament->quota) {
            return back()->with('error', 'Jumlah tim belum sesuai kuota bracket.');
        }

        DB::transaction(function () use ($tournament, $teamIds) {
            $this->buildDoubleElimination($tournament, $teamIds);

            $tournament->update([
                'bracket_generated_at' => now(),
            ]);
        });

        return redirect()->route('organizer.bracket', $tournament->id)
            ->with('success', 'Bracket berhasil diacak dan disimpan.');
    }

    private function buildDoubleElimination(Tournament $tournament, array $teamIds): void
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

    public function mulaiTurnamen($id)
    {
        $tournament = Tournament::findOrFail($id);

        if ($tournament->paidRegistrations()->count() < $tournament->quota) {
            return back()->with('error', 'Peserta belum penuh. Turnamen belum bisa dimulai.');
        }

        if (! $tournament->matches()->exists()) {
            return back()->with('error', 'Acak bracket terlebih dahulu sebelum memulai turnamen.');
        }

        $tournament->update(['status' => 'berjalan']);

        return redirect()->route('organizer.bracket', $tournament->id)
            ->with('success', 'Turnamen berhasil diubah ke status Berjalan.');
    }

    public function simpanRoom(Request $request, $match)
    {
        $data = $request->validate([
            'room_id' => 'nullable|string|max:255',
            'room_password' => 'nullable|string|max:255',
        ]);

        $match = TournamentMatch::findOrFail($match);
        $match->update($data);

        return back()->with('success', 'Room ID / Password disimpan.');
    }

    public function laporPemenang(Request $request, $match)
    {
        $data = $request->validate([
            'winner_id' => 'required|integer',
        ]);

        $match = TournamentMatch::with('tournament')->findOrFail($match);

        if ($match->winner_id) {
            return back()->with('error', 'Hasil pertandingan ini sudah dilaporkan.');
        }

        $winnerId = (int) $data['winner_id'];

        if (! in_array($winnerId, [$match->team1_id, $match->team2_id], true)) {
            return back()->with('error', 'Pemenang tidak valid untuk pertandingan ini.');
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
                AppNotification::create([
                    'user_id' => $userId,
                    'title' => 'Hasil pertandingan tersedia',
                    'message' => 'Hasil match '.$match->bracket.' ronde '.$match->round.' pada '.$match->tournament->title.' sudah diperbarui.',
                ]);
            }
        });

        return back()->with('success', 'Pemenang dilaporkan dan bracket diperbarui.');
    }
}
