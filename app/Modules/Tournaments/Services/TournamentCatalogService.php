<?php

namespace App\Modules\Tournaments\Services;

use App\Modules\Games\Services\GameCatalog;
use App\Modules\Registrations\Models\Registration;
use App\Modules\Tournaments\Models\Tournament;
use Illuminate\Support\Carbon;

/**
 * Layanan katalog turnamen publik.
 * Menyiapkan data turnamen, paket hadiah, filter pencarian, dan strip tanggal
 * untuk halaman landing, daftar turnamen, pencarian, serta detail turnamen.
 */
class TournamentCatalogService
{
    private const WINNER_NAMES = [
        'juara_1' => 'Garuda Esport',
        'juara_2' => 'Nexus Five',
        'mvp' => 'Reza "Viper"',
    ];

    private const STATUS_LABELS = [
        'mencari_peserta' => 'Mencari Peserta',
        'berjalan' => 'Berjalan',
        'selesai' => 'Selesai',
        'upcoming' => 'Akan Datang',
    ];

    /**
     * Mengembalikan seluruh turnamen publik yang sudah diformat untuk tampilan.
     */
    public function publicTournaments(): array
    {
        return Tournament::query()
            ->whereIn('game', ['mlbb', 'valorant', 'efootball'])
            ->whereIn('status', ['mencari_peserta', 'berjalan', 'selesai', 'upcoming'])
            ->withCount(['registrations as paid_registrations_count' => fn ($q) => $q->where('status', 'paid')])
            ->orderBy('start_date')
            ->get()
            ->map(function (Tournament $tournament) {
                $date = $tournament->start_date ? $tournament->start_date->copy() : Carbon::today();
                $finished = $tournament->status === 'selesai';
                $breakdown = TournamentPackage::breakdown($tournament->package ?? 'reguler', (int) $tournament->quota);

                return [
                    'id' => $tournament->id,
                    'title' => $tournament->title,
                    'game' => GameCatalog::label($tournament->game),
                    'game_id' => $tournament->game,
                    'banner_image' => $this->posterFor($tournament->custom_banner_reference ?? null, $tournament->game),
                    'package' => $tournament->package ?? 'reguler',
                    'is_spotlight' => ($tournament->package ?? 'reguler') !== 'reguler',
                    'mode' => 'Online',
                    'online' => true,
                    'date' => $date,
                    'date_key' => $date->format('Y-m-d'),
                    'date_label' => $this->formatTanggal($date),
                    'sort_date' => $date->timestamp,
                    'time' => '19:00',
                    'location' => 'Online - Server ArenaHub',
                    'participants' => $tournament->paid_registrations_count,
                    'quota' => $tournament->quota,
                    'price' => $breakdown['biaya_pendaftaran'],
                    'prize_pool' => $breakdown['pool_prize'],
                    'status' => $finished ? 'selesai' : 'upcoming',
                    'status_label' => self::STATUS_LABELS[$tournament->status] ?? 'Akan Datang',
                    'description' => $tournament->description ?: 'Turnamen '.GameCatalog::label($tournament->game).' online yang dikelola ArenaHub dengan escrow dan verifikasi admin.',
                    'rules' => [
                        'Turnamen diselenggarakan sepenuhnya secara online.',
                        'Peserta wajib hadir di room pertandingan 30 menit sebelum jadwal.',
                        'Format bracket double elimination dengan upper dan lower bracket.',
                        'Dana hadiah dikunci di escrow ArenaHub sampai turnamen selesai.',
                        'Keputusan panitia bersifat final.',
                    ],
                    'prizes' => $this->rincianHadiah($breakdown['pool_prize'], $finished ? self::WINNER_NAMES : []),
                ];
            })
            ->values()
            ->all();
    }

    /**
     * Memformat satu model turnamen untuk halaman daftar turnamen.
     */
    public function formatTournament(Tournament $tournament): array
    {
        $status = $tournament->status ?? 'upcoming';
        $finished = $status === 'selesai';
        $date = $tournament->start_date ? $tournament->start_date->copy() : Carbon::today();
        $breakdown = TournamentPackage::breakdown($tournament->package ?? 'reguler', (int) $tournament->quota);

        return [
            'id' => $tournament->id,
            'title' => $tournament->title,
            'game' => GameCatalog::label($tournament->game),
            'game_id' => $tournament->game,
            'banner_image' => $this->posterFor($tournament->custom_banner_reference ?? null, $tournament->game),
            'mode' => 'Online',
            'online' => true,
            'date' => $date,
            'date_key' => $date->format('Y-m-d'),
            'date_label' => $this->formatTanggal($date),
            'sort_date' => $date->timestamp,
            'time' => '19:00',
            'location' => 'Online - Server ArenaHub',
            'participants' => $tournament->paid_registrations_count,
            'quota' => $tournament->quota,
            'price' => $breakdown['biaya_pendaftaran'],
            'prize_pool' => $breakdown['pool_prize'],
            'status' => $status,
            'status_label' => self::STATUS_LABELS[$status] ?? 'Akan Datang',
            'description' => $tournament->description ?: 'Turnamen '.GameCatalog::label($tournament->game).' online yang dikelola ArenaHub dengan escrow dan verifikasi admin.',
            'rules' => [
                'Turnamen diselenggarakan sepenuhnya secara online.',
                'Peserta wajib hadir di room pertandingan 30 menit sebelum jadwal.',
                'Format bracket double elimination dengan upper dan lower bracket.',
                'Dana hadiah dikunci di escrow ArenaHub sampai turnamen selesai.',
                'Keputusan panitia bersifat final.',
            ],
            'prizes' => $this->rincianHadiah($breakdown['pool_prize'], $finished ? self::WINNER_NAMES : []),
            'package' => $tournament->package ?? 'reguler',
            'is_spotlight' => ($tournament->package ?? 'reguler') !== 'reguler',
            'organizer_name' => $tournament->organizer_name ?: 'ArenaHub',
            'organizer_email' => $tournament->organizer_email,
            'prize_1' => $breakdown['prizes'][0]['amount'],
            'prize_2' => $breakdown['prizes'][1]['amount'],
            'prize_mvp' => $breakdown['prizes'][2]['amount'],
            'commission' => $breakdown['komisi'],
        ];
    }

    /**
     * Menyusun data halaman landing: turnamen terdekat, spotlight, statistik, dan ticker.
     */
    public function homePayload(): array
    {
        $turnamen = $this->publicTournaments();
        $koleksi = collect($turnamen);

        $aktif = $koleksi->where('status', '!=', 'selesai');
        $terdekat = $aktif->sortBy('sort_date')->take(4)->values()->all();
        $spotlight = $koleksi->filter(fn ($item) => ($item['package'] ?? 'reguler') !== 'reguler')->take(4)->values()->all();
        if (count($spotlight) === 0) {
            $spotlight = $koleksi->take(4)->values()->all();
        }

        $stats = [
            'turnamen_terdaftar' => $koleksi->count(),
            'total_pool_prize' => (int) $koleksi->sum('prize_pool'),
            'tim_bertanding' => (int) $koleksi->sum('participants'),
            'escrow_terkunci' => (int) $koleksi->sum('prize_pool'),
        ];

        $ticker = $koleksi->take(4)->map(function ($item) {
            return $item['title'].' - '.$item['date_label'].' - Hadiah Rp '.number_format($item['prize_pool'], 0, ',', '.');
        })->all();

        return [
            'games' => GameCatalog::all(),
            'turnamen' => $turnamen,
            'turnamenTerdekat' => $terdekat,
            'spotlight' => $spotlight,
            'stats' => $stats,
            'ticker' => $ticker,
            'dateStrip' => $this->dateStrip(),
        ];
    }

    /**
     * Menyusun data halaman daftar turnamen dengan pemisahan spotlight dan reguler.
     */
    public function indexPayload(string $game = 'all'): array
    {
        $spotlightQuery = Tournament::query()
            ->with(['teams', 'registrations', 'paidRegistrations', 'matches', 'escrowTransactions'])
            ->whereIn('package', ['promosi', 'premium'])
            ->whereIn('game', ['mlbb', 'valorant', 'efootball'])
            ->withCount(['registrations as paid_registrations_count' => fn ($q) => $q->where('status', 'paid')])
            ->orderBy('start_date');

        $regularQuery = Tournament::query()
            ->with(['teams', 'registrations', 'paidRegistrations', 'matches', 'escrowTransactions'])
            ->where('package', 'reguler')
            ->whereIn('game', ['mlbb', 'valorant', 'efootball'])
            ->withCount(['registrations as paid_registrations_count' => fn ($q) => $q->where('status', 'paid')])
            ->orderBy('start_date');

        if ($game !== 'all') {
            $spotlightQuery->where('game', $game);
            $regularQuery->where('game', $game);
        }

        $spotlightTournaments = $spotlightQuery
            ->get()
            ->map(fn (Tournament $tournament) => $this->formatTournament($tournament))
            ->values();

        $regularTournaments = $regularQuery
            ->get()
            ->map(fn (Tournament $tournament) => $this->formatTournament($tournament))
            ->values();

        return [
            'games' => GameCatalog::all(),
            'spotlightTournaments' => $spotlightTournaments,
            'regularTournaments' => $regularTournaments,
            'game' => $game,
        ];
    }

    /**
     * Menyaring turnamen publik berdasarkan kata kunci, game, dan tanggal.
     */
    public function searchPayload(string $keyword, string $game, string $tanggal): array
    {
        $turnamen = collect($this->publicTournaments());

        if ($keyword !== '') {
            $turnamen = $turnamen->filter(fn ($item) => stripos($item['title'], $keyword) !== false);
        }
        if ($game !== '') {
            $turnamen = $turnamen->filter(fn ($item) => $item['game_id'] === $game);
        }
        if ($tanggal !== '' && $tanggal !== 'all') {
            $turnamen = $turnamen->filter(fn ($item) => $item['date_key'] === $tanggal);
        }

        return [
            'games' => GameCatalog::all(),
            'turnamen' => $turnamen->values()->all(),
            'q' => $keyword,
            'game' => $game,
            'dateStrip' => $this->dateStrip(),
        ];
    }

    /**
     * Mengambil satu turnamen publik berdasarkan ID.
     */
    public function findPublicTournament(int $id): ?array
    {
        return collect($this->publicTournaments())->firstWhere('id', $id);
    }

    /**
     * Mengambil daftar peserta terverifikasi untuk halaman detail turnamen.
     */
    public function participants(int $tournamentId, int $limit = 64): array
    {
        return Registration::where('tournament_id', $tournamentId)
            ->where('status', 'paid')
            ->orderBy('id')
            ->take($limit)
            ->get()
            ->values()
            ->map(fn (Registration $registration, $index) => [
                'team_name' => $registration->team_name,
                'captain_name' => $registration->captain_name,
                'seed' => $index + 1,
            ])
            ->all();
    }

    /**
     * Menyusun strip tanggal untuk filter cepat halaman publik.
     */
    public function dateStrip(): array
    {
        $hari = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        $bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        $strip = [
            ['label' => 'Semua', 'value' => 'all'],
            ['label' => 'Hari Ini', 'value' => Carbon::today()->format('Y-m-d')],
            ['label' => 'Besok', 'value' => Carbon::tomorrow()->format('Y-m-d')],
        ];

        for ($i = 2; $i <= 6; $i++) {
            $tanggal = Carbon::today()->addDays($i);
            $strip[] = [
                'label' => $hari[$tanggal->dayOfWeek].' '.$tanggal->day.' '.$bulan[$tanggal->month - 1],
                'value' => $tanggal->format('Y-m-d'),
            ];
        }

        return $strip;
    }

    /**
     * Menentukan gambar poster turnamen dari file upload atau fallback game.
     */
    public function posterFor(?string $reference, ?string $game): string
    {
        if ($reference) {
            return asset('storage/'.$reference);
        }

        return asset(GameCatalog::posterFallback($game));
    }

    /**
     * Memformat tanggal menjadi teks Bahasa Indonesia.
     */
    public function formatTanggal(Carbon $tanggal): string
    {
        $hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        return $hari[$tanggal->dayOfWeek].', '.$tanggal->day.' '.$bulan[$tanggal->month].' '.$tanggal->year;
    }

    /**
     * Menyusun rincian hadiah escrow; nama pemenang kosong sampai turnamen selesai.
     */
    public function rincianHadiah(int $pool, array $pemenang = []): array
    {
        $komponen = TournamentPackage::prizeRows($pool);

        return array_map(function ($item) use ($pool, $pemenang) {
            return [
                'key' => $item['key'],
                'label' => $item['label'],
                'percent' => $item['percent'],
                'amount' => (int) ($item['amount'] ?? round($pool * $item['percent'] / 100)),
                'winner' => $pemenang[$item['key']] ?? null,
            ];
        }, $komponen);
    }
}
