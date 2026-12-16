<?php

namespace App\Modules\Organizers\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Matches\Models\TournamentMatch;
use App\Modules\Matches\Services\BracketService;
use App\Modules\Matches\Services\MatchService;
use App\Modules\Payments\Models\EscrowTransaction;
use App\Modules\Registrations\Models\Registration;
use App\Modules\Teams\Models\Team;
use App\Modules\Tournaments\Models\Tournament;
use App\Modules\Tournaments\Services\TournamentPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class OrganizerController extends Controller
{
    public function __construct(
        private BracketService $bracketService,
        private MatchService $matchService,
    ) {}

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
        $breakdown = TournamentPackage::breakdown($paket, $quota);

        return [$breakdown['pool_prize'], $breakdown['biaya_paket'], $breakdown];
    }

    private function base44Fields(array $data, $organizer): array
    {
        $pool = (int) $data['pool_prize'];
        $prizes = TournamentPackage::prizeRows($pool);
        $prize1 = (int) $prizes[0]['amount'];
        $prize2 = (int) $prizes[1]['amount'];

        return [
            'organizer_id' => $organizer?->id,
            'organizer_name' => $organizer?->name,
            'organizer_email' => $organizer?->email,
            'is_spotlight' => ($data['paket'] ?? 'reguler') !== 'reguler',
            'prize_1' => $prize1,
            'prize_2' => $prize2,
            'prize_mvp' => (int) $prizes[2]['amount'],
            'commission' => (int) ($data['komisi'] ?? 0),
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
        [$data['pool_prize'], $data['platform_fee'], $breakdown] = $this->paketData($data['paket'], $data['quota']);
        $data['price'] = $breakdown['biaya_pendaftaran'];
        $data['komisi'] = $breakdown['komisi'];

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
            $this->bracketService->buildDoubleElimination($tournament, $teamIds);

            $tournament->update([
                'bracket_generated_at' => now(),
            ]);
        });

        return redirect()->route('organizer.bracket', $tournament->id)
            ->with('success', 'Bracket berhasil diacak dan disimpan.');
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
        $this->matchService->saveRoom($match, $data);

        return back()->with('success', 'Room ID / Password disimpan.');
    }

    public function laporPemenang(Request $request, $match)
    {
        $data = $request->validate([
            'winner_id' => 'required|integer',
        ]);

        $match = TournamentMatch::with('tournament')->findOrFail($match);
        $error = $this->matchService->reportWinner($match, (int) $data['winner_id']);

        if ($error) {
            return back()->with('error', $error);
        }

        return back()->with('success', 'Pemenang dilaporkan dan bracket diperbarui.');
    }
}
