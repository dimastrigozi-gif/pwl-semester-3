<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\AppNotification;
use App\Models\EscrowTransaction;
use App\Models\Registration;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\TournamentMatch;
use App\Models\User;
use App\Models\Wallet;
use App\Support\TournamentPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PageController extends Controller
{
    // hanya tiga game yang didukung platform
    private function daftarGame(): array
    {
        return [
            ['id' => 'mlbb', 'name' => 'Mobile Legends'],
            ['id' => 'valorant', 'name' => 'Valorant'],
            ['id' => 'efootball', 'name' => 'eFootball'],
        ];
    }

    // data dummy lama, disimpan sebagai fallback referensi
    private function daftarTurnamenDummy(): array
    {
        $now = Carbon::now()->startOfDay();

        $raw = [
            [
                'title' => 'MLBB Campus Championship',
                'game' => 'Mobile Legends',
                'game_id' => 'mlbb',
                'banner_image' => 'images/posters/poster1.jpg',
                'offset' => 0,
                'time' => '19:00',
                'participants' => 29,
                'quota' => 32,
                'price' => 50000,
                'prize_pool' => 5000000,
                'status' => 'upcoming',
            ],
            [
                'title' => 'Valorant Night Series',
                'game' => 'Valorant',
                'game_id' => 'valorant',
                'banner_image' => 'images/posters/poster2.jpg',
                'offset' => 1,
                'time' => '20:00',
                'participants' => 14,
                'quota' => 16,
                'price' => 75000,
                'prize_pool' => 3500000,
                'status' => 'upcoming',
            ],
            [
                'title' => 'eFootball Pro League',
                'game' => 'eFootball',
                'game_id' => 'efootball',
                'banner_image' => 'images/posters/poster3.jpg',
                'offset' => 2,
                'time' => '18:30',
                'participants' => 20,
                'quota' => 32,
                'price' => 0,
                'prize_pool' => 2500000,
                'status' => 'upcoming',
            ],
            [
                'title' => 'MLBB Sultan Cup',
                'game' => 'Mobile Legends',
                'game_id' => 'mlbb',
                'banner_image' => 'images/posters/poster4.jpg',
                'offset' => 4,
                'time' => '19:30',
                'participants' => 31,
                'quota' => 32,
                'price' => 100000,
                'prize_pool' => 8000000,
                'status' => 'upcoming',
            ],
            [
                'title' => 'Valorant Ace Invitational',
                'game' => 'Valorant',
                'game_id' => 'valorant',
                'banner_image' => 'images/posters/poster5.jpg',
                'offset' => 5,
                'time' => '21:00',
                'participants' => 9,
                'quota' => 16,
                'price' => 50000,
                'prize_pool' => 4000000,
                'status' => 'upcoming',
            ],
            [
                'title' => 'eFootball Champions Cup',
                'game' => 'eFootball',
                'game_id' => 'efootball',
                'banner_image' => 'images/posters/poster6.jpg',
                'offset' => 7,
                'time' => '16:00',
                'participants' => 12,
                'quota' => 16,
                'price' => 25000,
                'prize_pool' => 1500000,
                'status' => 'upcoming',
            ],
            [
                'title' => 'MLBB Women Series',
                'game' => 'Mobile Legends',
                'game_id' => 'mlbb',
                'offset' => 9,
                'time' => '15:00',
                'participants' => 8,
                'quota' => 16,
                'price' => 0,
                'prize_pool' => 2000000,
                'status' => 'upcoming',
            ],
            [
                'title' => 'Valorant Campus Clash',
                'game' => 'Valorant',
                'game_id' => 'valorant',
                'offset' => -2,
                'time' => '20:00',
                'participants' => 16,
                'quota' => 16,
                'price' => 60000,
                'prize_pool' => 3000000,
                'status' => 'selesai',
            ],
        ];

        $pemenang = [
            'juara_1' => 'Garuda Esport',
            'juara_2' => 'Nexus Five',
            'mvp' => 'Reza "Viper"',
        ];

        $turnamen = [];

        foreach ($raw as $index => $item) {
            $tanggal = $now->copy()->addDays($item['offset']);
            $selesai = $item['status'] === 'selesai';

            $turnamen[] = [
                'id' => $index + 1,
                'title' => $item['title'],
                'game' => $item['game'],
                'game_id' => $item['game_id'],
                'banner_image' => $item['banner_image'] ?? null,
                'mode' => 'Online',
                'online' => true,
                'date' => $tanggal,
                'date_key' => $tanggal->format('Y-m-d'),
                'date_label' => $this->formatTanggal($tanggal),
                'sort_date' => $tanggal->timestamp,
                'time' => $item['time'],
                'location' => 'Online - Server ArenaHub',
                'participants' => $item['participants'],
                'quota' => $item['quota'],
                'price' => $item['price'],
                'prize_pool' => $item['prize_pool'],
                'status' => $item['status'],
                'status_label' => $selesai ? 'Selesai' : 'Akan Datang',
                'description' => 'Turnamen '.$item['game'].' online yang mempertemukan tim terbaik dari seluruh Indonesia. Seluruh pertandingan dimainkan secara daring dengan pengawasan panitia ArenaHub.',
                'rules' => [
                    'Turnamen diselenggarakan sepenuhnya secara online.',
                    'Peserta wajib hadir di room pertandingan 30 menit sebelum jadwal.',
                    'Format single elimination, final best of 3.',
                    'Dana hadiah dikunci di escrow ArenaHub sampai turnamen selesai.',
                    'Keputusan panitia bersifat final.',
                ],
                'prizes' => $this->rincianHadiah($item['prize_pool'], $selesai ? $pemenang : []),
            ];
        }

        return $turnamen;
    }

    private function daftarTurnamenData(): array
    {
        $games = [
            'mlbb' => 'Mobile Legends',
            'valorant' => 'Valorant',
            'efootball' => 'eFootball',
        ];

        $statusLabels = [
            'mencari_peserta' => 'Mencari Peserta',
            'berjalan' => 'Berjalan',
            'selesai' => 'Selesai',
            'upcoming' => 'Akan Datang',
        ];

        $pemenang = [
            'juara_1' => 'Garuda Esport',
            'juara_2' => 'Nexus Five',
            'mvp' => 'Reza "Viper"',
        ];

        return Tournament::query()
            ->whereIn('game', ['mlbb', 'valorant', 'efootball'])
            ->whereIn('status', ['mencari_peserta', 'berjalan', 'selesai', 'upcoming'])
            ->withCount(['registrations as paid_registrations_count' => fn ($q) => $q->where('status', 'paid')])
            ->orderBy('start_date')
            ->get()
            ->map(function (Tournament $t) use ($games, $statusLabels, $pemenang) {
                $date = $t->start_date ? $t->start_date->copy() : Carbon::today();
                $finished = $t->status === 'selesai';
                $breakdown = TournamentPackage::breakdown($t->package ?? 'reguler', (int) $t->quota);

                return [
                    'id' => $t->id,
                    'title' => $t->title,
                    'game' => $games[$t->game] ?? strtoupper($t->game),
                    'game_id' => $t->game,
                    'banner_image' => $this->posterFor($t->custom_banner_reference ?? null, $t->game),
                    'package' => $t->package ?? 'reguler',
                    'is_spotlight' => ($t->package ?? 'reguler') !== 'reguler',
                    'mode' => 'Online',
                    'online' => true,
                    'date' => $date,
                    'date_key' => $date->format('Y-m-d'),
                    'date_label' => $this->formatTanggal($date),
                    'sort_date' => $date->timestamp,
                    'time' => '19:00',
                    'location' => 'Online - Server ArenaHub',
                    'participants' => $t->paid_registrations_count,
                    'quota' => $t->quota,
                    'price' => $breakdown['biaya_pendaftaran'],
                    'prize_pool' => $breakdown['pool_prize'],
                    'status' => $finished ? 'selesai' : 'upcoming',
                    'status_label' => $statusLabels[$t->status] ?? 'Akan Datang',
                    'description' => $t->description ?: 'Turnamen '.($games[$t->game] ?? $t->game).' online yang dikelola ArenaHub dengan escrow dan verifikasi admin.',
                    'rules' => [
                        'Turnamen diselenggarakan sepenuhnya secara online.',
                        'Peserta wajib hadir di room pertandingan 30 menit sebelum jadwal.',
                        'Format bracket double elimination dengan upper dan lower bracket.',
                        'Dana hadiah dikunci di escrow ArenaHub sampai turnamen selesai.',
                        'Keputusan panitia bersifat final.',
                    ],
                    'prizes' => $this->rincianHadiah($breakdown['pool_prize'], $finished ? $pemenang : []),
                ];
            })
            ->values()
            ->all();
    }

    private function formatTurnamen(Tournament $t): array
    {
        $games = [
            'mlbb' => 'Mobile Legends',
            'valorant' => 'Valorant',
            'efootball' => 'eFootball',
        ];

        $statusLabels = [
            'mencari_peserta' => 'Mencari Peserta',
            'berjalan' => 'Berjalan',
            'selesai' => 'Selesai',
            'upcoming' => 'Akan Datang',
        ];

        $pemenang = [
            'juara_1' => 'Garuda Esport',
            'juara_2' => 'Nexus Five',
            'mvp' => 'Reza "Viper"',
        ];

        $status = $t->status ?? 'upcoming';
        $finished = $status === 'selesai';
        $date = $t->start_date ? $t->start_date->copy() : Carbon::today();
        $breakdown = TournamentPackage::breakdown($t->package ?? 'reguler', (int) $t->quota);

        return [
            'id' => $t->id,
            'title' => $t->title,
            'game' => $games[$t->game] ?? strtoupper($t->game),
            'game_id' => $t->game,
            'banner_image' => $this->posterFor($t->custom_banner_reference ?? null, $t->game),
            'mode' => 'Online',
            'online' => true,
            'date' => $date,
            'date_key' => $date->format('Y-m-d'),
            'date_label' => $this->formatTanggal($date),
            'sort_date' => $date->timestamp,
            'time' => '19:00',
            'location' => 'Online - Server ArenaHub',
            'participants' => $t->paid_registrations_count,
            'quota' => $t->quota,
            'price' => $breakdown['biaya_pendaftaran'],
            'prize_pool' => $breakdown['pool_prize'],
            'status' => $status,
            'status_label' => $statusLabels[$status] ?? 'Akan Datang',
            'description' => $t->description ?: 'Turnamen '.($games[$t->game] ?? $t->game).' online yang dikelola ArenaHub dengan escrow dan verifikasi admin.',
            'rules' => [
                'Turnamen diselenggarakan sepenuhnya secara online.',
                'Peserta wajib hadir di room pertandingan 30 menit sebelum jadwal.',
                'Format bracket double elimination dengan upper dan lower bracket.',
                'Dana hadiah dikunci di escrow ArenaHub sampai turnamen selesai.',
                'Keputusan panitia bersifat final.',
            ],
            'prizes' => $this->rincianHadiah($breakdown['pool_prize'], $finished ? $pemenang : []),
            'package' => $t->package ?? 'reguler',
            'is_spotlight' => ($t->package ?? 'reguler') !== 'reguler',
            'organizer_name' => $t->organizer_name ?: 'ArenaHub',
            'organizer_email' => $t->organizer_email,
            'prize_1' => $breakdown['prizes'][0]['amount'],
            'prize_2' => $breakdown['prizes'][1]['amount'],
            'prize_mvp' => $breakdown['prizes'][2]['amount'],
            'commission' => $breakdown['komisi'],
        ];
    }

    private function posterFor(?string $reference, ?string $game): string
    {
        if ($reference) {
            return asset('storage/'.$reference);
        }

        $fallback = [
            'mlbb' => 'images/posters/poster1.jpg',
            'valorant' => 'images/posters/poster2.jpg',
            'efootball' => 'images/posters/poster3.jpg',
        ];

        return asset($fallback[$game] ?? 'images/posters/poster1.jpg');
    }

    private function formatTanggal(Carbon $tanggal): string
    {
        $hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        return $hari[$tanggal->dayOfWeek].', '.$tanggal->day.' '.$bulan[$tanggal->month].' '.$tanggal->year;
    }

    // rincian hadiah escrow, nama pemenang kosong sampai turnamen selesai
    private function rincianHadiah(int $pool, array $pemenang = []): array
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

    private function tanggalStrip(): array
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

    public function home()
    {
        $turnamen = $this->daftarTurnamenData();
        $koleksi = collect($turnamen);

        $aktif = $koleksi->where('status', '!=', 'selesai');
        $terdekat = $aktif->sortBy('sort_date')->take(4)->values()->all();
        $spotlight = $koleksi->filter(fn ($t) => ($t['package'] ?? 'reguler') !== 'reguler')->take(4)->values()->all();
        if (count($spotlight) === 0) {
            $spotlight = $koleksi->take(4)->values()->all();
        }

        $stats = [
            'turnamen_terdaftar' => $koleksi->count(),
            'total_pool_prize' => (int) $koleksi->sum('prize_pool'),
            'tim_bertanding' => (int) $koleksi->sum('participants'),
            'escrow_terkunci' => (int) $koleksi->sum('prize_pool'),
        ];

        $ticker = $koleksi->take(4)->map(function ($t) {
            return $t['title'].' - '.$t['date_label'].' - Hadiah Rp '.number_format($t['prize_pool'], 0, ',', '.');
        })->all();

        return view('pages.home', [
            'games' => $this->daftarGame(),
            'turnamen' => $turnamen,
            'turnamenTerdekat' => $terdekat,
            'spotlight' => $spotlight,
            'stats' => $stats,
            'ticker' => $ticker,
            'dateStrip' => $this->tanggalStrip(),
        ]);
    }

    public function daftarTurnamen(Request $request)
    {
        $game = $request->query('game', 'all');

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
            ->map(fn (Tournament $t) => $this->formatTurnamen($t))
            ->values();

        $regularTournaments = $regularQuery
            ->get()
            ->map(fn (Tournament $t) => $this->formatTurnamen($t))
            ->values();

        return view('pages.tournaments.index', [
            'games' => $this->daftarGame(),
            'spotlightTournaments' => $spotlightTournaments,
            'regularTournaments' => $regularTournaments,
            'game' => $game,
        ]);
    }

    public function cariTurnamen(Request $request)
    {
        $q = $request->query('q', '');
        $game = $request->query('game', '');
        $tanggal = $request->query('tanggal', '');

        $turnamen = collect($this->daftarTurnamenData());

        if ($q !== '') {
            $turnamen = $turnamen->filter(fn ($t) => stripos($t['title'], $q) !== false);
        }
        if ($game !== '') {
            $turnamen = $turnamen->filter(fn ($t) => $t['game_id'] === $game);
        }
        if ($tanggal !== '' && $tanggal !== 'all') {
            $turnamen = $turnamen->filter(fn ($t) => $t['date_key'] === $tanggal);
        }

        return view('pages.cari-turnamen', [
            'games' => $this->daftarGame(),
            'turnamen' => $turnamen->values()->all(),
            'q' => $q,
            'game' => $game,
            'dateStrip' => $this->tanggalStrip(),
        ]);
    }

    public function detailTurnamen($id)
    {
        $t = collect($this->daftarTurnamenData())->firstWhere('id', (int) $id);

        if (! $t) {
            abort(404);
        }

        $participants = Registration::where('tournament_id', (int) $id)
            ->where('status', 'paid')
            ->orderBy('id')
            ->take(64)
            ->get()
            ->values()
            ->map(fn (Registration $r, $i) => [
                'team_name' => $r->team_name,
                'captain_name' => $r->captain_name,
                'seed' => $i + 1,
            ])
            ->all();

        $isRegistered = auth()->check()
            ? Registration::where('tournament_id', (int) $id)->where('user_id', auth()->id())->exists()
            : false;

        return view('pages.detail-turnamen', [
            't' => $t,
            'participants' => $participants,
            'isRegistered' => $isRegistered,
        ]);
    }

    public function pendaftaran($id)
    {
        $t = collect($this->daftarTurnamenData())->firstWhere('id', (int) $id);

        if (! $t) {
            abort(404);
        }

        return view('pages.pendaftaran', [
            't' => $t,
        ]);
    }

    public function pembayaran(Request $request, $id)
    {
        $t = collect($this->daftarTurnamenData())->firstWhere('id', (int) $id);

        if (! $t) {
            abort(404);
        }

        $registration = null;

        if ($request->query('reg')) {
            $registration = Registration::where('tournament_id', (int) $id)
                ->where('id', (int) $request->query('reg'))
                ->first();
        }

        return view('pages.pembayaran', [
            't' => $t,
            'registration' => $registration,
        ]);
    }

    public function simpanPendaftaran(Request $request, $id)
    {
        $tournament = Tournament::findOrFail($id);

        $data = $request->validate([
            'team_name' => 'required|string|max:255',
            'captain_name' => 'required|string|max:255',
            'game_id' => 'required|string|max:255',
            'payment_type' => 'required|string|in:qris,bank',
            'account_detail' => 'required|string|max:255',
        ]);

        Registration::create([
            'tournament_id' => $tournament->id,
            'user_id' => $request->user()->id,
            'team_name' => $data['team_name'],
            'captain_name' => $data['captain_name'],
            'game_id' => $data['game_id'],
            'whatsapp' => $request->input('whatsapp', '-'),
            'payment_type' => $data['payment_type'],
            'account_detail' => $data['account_detail'],
            'amount' => $tournament->price,
            'status' => 'pending',
        ]);

        return redirect()->route('detail-turnamen', $tournament->id)->with('success', 'Pendaftaran Berhasil! Pembayaran Anda telah dikonfirmasi. Silakan pantau halaman ini untuk menunggu bracket pertandingan dibuka.');
    }

    public function prosesPembayaran(Request $request, $id)
    {
        $data = $request->validate([
            'registration_id' => 'required|integer',
            'metode' => 'required|string|max:50',
        ]);

        $registration = Registration::with('tournament')
            ->where('tournament_id', (int) $id)
            ->findOrFail($data['registration_id']);

        if ($registration->status === 'paid') {
            return redirect()->route('detail-turnamen', $id)
                ->with('success', 'Pembayaran sudah tercatat sebelumnya.');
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

            AppNotification::create([
                'user_id' => $registration->user_id,
                'title' => 'Pembayaran berhasil',
                'message' => 'Pembayaran tim '.$registration->team_name.' untuk '.$registration->tournament->title.' berhasil masuk escrow.',
            ]);
        });

        return redirect()->route('detail-turnamen', $id)
            ->with('success', 'Pembayaran berhasil. Slot tim kamu sudah terkunci di escrow.');
    }

    public function turnamenSaya()
    {
        $turnamen = [
            ['title' => 'Valorant Campus Clash', 'game' => 'Valorant', 'date' => '18 November 2026', 'status' => 'Selesai', 'placement' => 'Juara 2'],
            ['title' => 'MLBB Campus Championship', 'game' => 'Mobile Legends', 'date' => '26 November 2026', 'status' => 'Terdaftar', 'placement' => '-'],
            ['title' => 'eFootball Pro League', 'game' => 'eFootball', 'date' => '28 November 2026', 'status' => 'Menunggu Verifikasi', 'placement' => '-'],
        ];

        return view('pages.turnamen-saya', [
            'turnamen' => $turnamen,
        ]);
    }

    public function jadwal()
    {
        $jadwal = collect($this->daftarTurnamenData())
            ->where('status', '!=', 'selesai')
            ->map(function ($t) {
                return [
                    'title' => $t['title'],
                    'game' => $t['game'],
                    'date' => $t['date_label'],
                    'time' => $t['time'],
                    'round' => 'Babak Penyisihan',
                ];
            })
            ->values()
            ->all();

        return view('pages.jadwal', [
            'jadwal' => $jadwal,
        ]);
    }

    public function tentang()
    {
        return view('pages.tentang', [
            'games' => $this->daftarGame(),
        ]);
    }

    public function paketPenyelenggara()
    {
        return view('pages.paket-penyelenggara');
    }

    public function pilihPaket(Request $request, $paket)
    {
        $request->session()->put('paket_penyelenggara', $paket);

        return redirect()->route('organizer.buat-turnamen');
    }

    public function profil()
    {
        $user = auth()->user();

        return view('pages.profil', [
            'user' => $user ? $user->toArray() : session('user'),
        ]);
    }

    public function pengaturanBantuan()
    {
        $authUser = auth()->user();

        $user = $authUser ? [
            'name' => $authUser->name ?: 'Budi Santoso',
            'email' => $authUser->email ?: 'budi.santoso@email.com',
            'username' => $authUser->username ?: 'WolfBud',
            'phone' => $authUser->phone ?: '0812-8899-7788',
            'game_id' => $authUser->game_id ?: '21948 3317 (2284)',
            'role' => $authUser->role ?: 'peserta',
            'roles' => method_exists($authUser, 'allRoles') ? $authUser->allRoles() : ($authUser->roles ?: ['peserta']),
        ] : [
            'name' => 'Budi Santoso',
            'email' => 'budi.santoso@email.com',
            'username' => 'WolfBud',
            'phone' => '0812-8899-7788',
            'game_id' => '21948 3317 (2284)',
            'role' => 'peserta',
            'roles' => ['peserta', 'organizer'],
        ];

        return view('pages.peserta.pengaturan', [
            'user' => $user,
        ]);
    }

    // akun demo: super admin dan user dengan role ganda
    private function akunDemo(): array
    {
        return [
            'admin@arenahub.id' => [
                'name' => 'Super Admin',
                'email' => 'admin@arenahub.id',
                'role' => 'super_admin',
                'roles' => ['super_admin'],
                'redirect' => 'admin.dashboard',
            ],
            'budi.santoso@email.com' => [
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@email.com',
                'role' => 'peserta',
                'roles' => ['peserta', 'organizer'],
                'redirect' => 'home',
            ],
        ];
    }

    public function autoLoginSuperAdmin(Request $request)
    {
        $superRoles = ['super_admin', 'SUPER_ADMIN', 'admin'];
        $superEmails = ['admin@arenahub.id', 'admin@turnamen.test'];

        $user = User::query()->whereIn('email', $superEmails)->first();

        if (! $user) {
            $user = User::query()->whereIn('role', $superRoles)->first();
        }

        if (! $user) {
            $user = User::query()->get()->first(fn (User $u) => $u->hasAnyRole($superRoles));
        }

        if (! $user) {
            $username = 'superadmin';
            if (User::where('username', $username)->exists()) {
                $username = 'superadmin-'.now()->timestamp;
            }

            $user = User::firstOrCreate(
                ['email' => 'admin@arenahub.id'],
                [
                    'name' => 'Super Admin',
                    'username' => $username,
                    'password' => Hash::make('password'),
                    'role' => 'super_admin',
                    'roles' => ['super_admin'],
                ]
            );
        }

        $roles = $user->allRoles();
        if (! in_array('super_admin', $roles, true)) {
            $roles[] = 'super_admin';
        }
        $roles = array_values(array_unique($roles));

        $user->forceFill([
            'role' => 'super_admin',
            'roles' => $roles,
        ])->save();

        Auth::login($user);
        $request->session()->regenerate();

        $request->session()->put('user', [
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'roles' => $roles,
        ]);

        return redirect()->route('admin.dashboard');
    }

    public function loginEntry(Request $request)
    {
        if ($request->query('demo') === 'superadmin') {
            return redirect()->route('superadmin.autologin');
        }

        return view('pages.signin');
    }

    public function signInForm()
    {
        return view('pages.signin');
    }

    public function signIn(Request $request)
    {
        $request->validate([
            'email' => 'required|string',
            'password' => 'required|string',
        ]);

        $login = strtolower(trim($request->email));
        $allowedEmails = ['budi.santoso@email.com', 'organizer@arenahub.id'];

        $user = User::query()
            ->whereRaw('LOWER(email) = ?', [$login])
            ->orWhereRaw('LOWER(username) = ?', [$login])
            ->first();

        if (! $user || ! Hash::check($request->password, $user->password) || ! in_array(strtolower($user->email), $allowedEmails, true)) {
            return back()->withErrors(['email' => 'Email atau password salah.'])->withInput();
        }

        Auth::login($user);
        $request->session()->regenerate();

        $roles = $user->roles ?: [$user->role];

        $request->session()->put('user', [
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'roles' => $roles,
        ]);

        if ($user->role === 'organizer' || $user->role === 'penyelenggara') {
            return redirect()->route('penyelenggara.dashboard');
        }

        return redirect()->route('peserta.dashboard');
    }

    public function signUpForm()
    {
        return view('pages.signup');
    }

    public function signUp(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:peserta,organizer',
        ]);

        $roles = $request->role === 'organizer' ? ['organizer', 'peserta'] : ['peserta'];

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => strtolower(trim($request->email)),
            'password' => $request->password,
            'role' => $request->role,
            'roles' => $roles,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        $request->session()->put('user', [
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'roles' => $roles,
        ]);

        return redirect()->route('home');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function dashboardUser()
    {
        return view('pages.dashboard');
    }

    public function dashboardAdmin()
    {
        $turnamen = Tournament::query()
            ->withCount(['registrations as paid_registrations_count' => fn ($q) => $q->where('status', 'paid')])
            ->latest()
            ->get()
            ->map(function ($t) {
                $status = $t->status;

                if ($status === 'pending') {
                    $status = 'menunggu_verifikasi';
                } elseif ($status === 'upcoming') {
                    $status = 'mencari_peserta';
                }

                if (! in_array($status, ['menunggu_verifikasi', 'mencari_peserta', 'berjalan', 'selesai'], true)) {
                    $status = 'mencari_peserta';
                }

                $label = [
                    'menunggu_verifikasi' => 'Menunggu Verifikasi',
                    'mencari_peserta' => 'Mencari Peserta',
                    'berjalan' => 'Berjalan',
                    'selesai' => 'Selesai',
                ][$status];

                $game = [
                    'mlbb' => 'Mobile Legends',
                    'valorant' => 'Valorant',
                    'efootball' => 'eFootball',
                ][$t->game] ?? strtoupper($t->game);

                return [
                    'id' => $t->id,
                    'title' => $t->title,
                    'game' => $game,
                    'status' => $status,
                    'status_label' => $label,
                    'quota' => $t->quota,
                    'participants' => $t->paid_registrations_count,
                    'package' => $t->package ?? 'reguler',
                    'platform_fee' => $t->platform_fee ?? 50000,
                    'pool_prize' => (int) ($t->pool_prize ?? 0),
                    'created_at' => $t->created_at ? $t->created_at->format('d M Y H:i') : '-',
                    'created_at_raw' => $t->created_at ? $t->created_at->toDateString() : null,
                    'verified_by' => $t->verified_by,
                    'verified_at' => $t->verified_at ? $t->verified_at->format('d M Y H:i') : null,
                ];
            })->all();

        $pencairan = EscrowTransaction::where('type', 'prize')
            ->latest()
            ->limit(10)
            ->get()
            ->map(function (EscrowTransaction $tx) {
                $status = match ($tx->status) {
                    'processing' => 'Diproses',
                    'released' => 'Dibayar',
                    default => 'Menunggu Review',
                };

                return [
                    'id' => $tx->id,
                    'turnamen' => $tx->tournament?->title ?? 'Turnamen',
                    'pemenang' => $tx->description ?? 'Juara Turnamen',
                    'jumlah' => $tx->amount,
                    'status' => $status,
                    'tanggal' => $tx->created_at->format('d M Y'),
                ];
            })->all();

        $saldoEscrow = (int) EscrowTransaction::where('status', 'held')->sum('amount')
            + (int) EscrowTransaction::where('type', 'prize')->whereIn('status', ['pending', 'processing'])->sum('amount');

        $antrean = EscrowTransaction::where('type', 'prize')->whereIn('status', ['pending', 'processing'])->count();

        $pencairanBulanIni = (int) EscrowTransaction::where('type', 'prize')
            ->where('status', 'released')
            ->where('processed_at', '>=', now()->startOfMonth())
            ->sum('amount');

        $komisi = (int) EscrowTransaction::where('type', 'platform_fee')
            ->where('status', 'paid')
            ->sum('amount');

        $aktivitas = EscrowTransaction::latest()->limit(5)->get()->map(function (EscrowTransaction $tx) {
            $isIncome = $tx->type !== 'prize';

            return [
                'teks' => $tx->description ?: ucfirst($tx->type),
                'nominal' => $isIncome ? $tx->amount : -$tx->amount,
                'waktu' => $tx->created_at->diffForHumans(),
                'tipe' => $isIncome ? 'masuk' : 'keluar',
            ];
        })->all();

        return view('pages.admin.dashboard', [
            'data' => [
                'saldo_escrow' => $saldoEscrow,
                'antrean_pencairan' => $antrean,
                'pencairan_bulan_ini' => $pencairanBulanIni,
                'komisi_platform' => $komisi,
                'turnamen_aktif' => Tournament::where('status', 'berjalan')->count(),
                'total_pengguna' => User::count(),
                'pencairan' => $pencairan,
                'aktivitas' => $aktivitas,
                'turnamen' => $turnamen,
            ],
        ]);
    }

    public function tournamentsAdmin()
    {
        return view('pages.admin.tournaments');
    }

    public function turnamenDetailAdmin($id)
    {
        return view('pages.admin.turnamen-detail', [
            'id' => (int) $id,
        ]);
    }

    public function activityAdmin()
    {
        return view('pages.admin.activity');
    }

    public function reportAdmin()
    {
        $usersTotal = (int) User::count();
        $tournamentsTotal = (int) Tournament::count();
        $registrationsTotal = (int) Registration::count();
        $paymentsTotal = (int) EscrowTransaction::whereIn('type', ['registration', 'platform_fee'])->count();
        $matchesTotal = 0;
        try {
            $matchesTotal = (int) DB::table('matches')->count();
        } catch (\Throwable $e) {
            $matchesTotal = 0;
        }

        $peserta = (int) User::where('role', 'peserta')->count();
        $penyelenggara = (int) User::whereIn('role', ['organizer', 'penyelenggara'])->count();
        $superAdmin = (int) User::where('role', 'super_admin')->count();

        $recentActivities = [
            ['time' => '16:36', 'user' => 'UKM Poliwangi', 'activity' => 'Buka pendaftaran MLBB Legends Cup', 'type' => 'Turnamen', 'tone' => 'amber'],
            ['time' => '14:10', 'user' => 'Sistem', 'activity' => 'Semifinal 8 tim sedang berlangsung', 'type' => 'Turnamen', 'tone' => 'amber'],
            ['time' => '10:05', 'user' => 'peserta_01', 'activity' => 'Pembayaran pendaftaran dicatat', 'type' => 'Dana', 'tone' => 'emerald'],
            ['time' => '09:20', 'user' => 'Super Admin', 'activity' => 'Menyetujui penyelenggara UKM Poliwangi', 'type' => 'User', 'tone' => 'slate'],
        ];

        return view('pages.admin.laporan', [
            'stats' => [
                'users' => $usersTotal ?: 96,
                'tournaments' => $tournamentsTotal ?: 12,
                'registrations' => $registrationsTotal ?: 214,
                'payments' => $paymentsTotal ?: 152,
                'matches' => $matchesTotal ?: 48,
            ],
            'roles' => [
                ['label' => 'Peserta', 'count' => $peserta ?: 80, 'color' => 'bg-[#DC2626]'],
                ['label' => 'Penyelenggara', 'count' => $penyelenggara ?: 15, 'color' => 'bg-[#18181B]'],
                ['label' => 'Super Admin', 'count' => $superAdmin ?: 1, 'color' => 'bg-[#F59E0B]'],
            ],
            'recentActivities' => $recentActivities,
        ]);
    }

    public function settingsAdmin()
    {
        return view('pages.admin.pengaturan');
    }

    public function usersAdmin()
    {
        $users = User::query()
            ->orderBy('name')
            ->get()
            ->map(function (User $user) {
                $roleKey = match (true) {
                    $user->hasRole('super_admin') => 'super_admin',
                    $user->hasRole('organizer'), $user->hasRole('penyelenggara') => 'penyelenggara',
                    default => 'peserta',
                };

                $roleLabel = [
                    'super_admin' => 'Super Admin',
                    'penyelenggara' => 'Penyelenggara',
                    'peserta' => 'Peserta',
                ][$roleKey];

                $name = $user->name ?: 'Pengguna ArenaHub';
                $initials = collect(explode(' ', trim($name)))
                    ->filter()
                    ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
                    ->take(2)
                    ->implode('') ?: 'AR';

                return [
                    'name' => $name,
                    'email' => $user->email,
                    'role_key' => $roleKey,
                    'role_label' => $roleLabel,
                    'initials' => $initials,
                    'joined' => $user->created_at ? $user->created_at->format('d M Y') : '-',
                ];
            })
            ->all();

        return view('pages.admin.users', [
            'users' => $users,
        ]);
    }

    public function verifikasiTurnamen($id)
    {
        $turnamen = Tournament::findOrFail($id);

        $admin = auth()->user();

        DB::transaction(function () use ($turnamen, $admin) {
            $turnamen->update([
                'status' => 'mencari_peserta',
                'verified_by' => $admin?->name ?? 'Super Admin',
                'verified_at' => now(),
            ]);

            EscrowTransaction::where('tournament_id', $turnamen->id)
                ->where('type', 'platform_fee')
                ->where('status', 'pending')
                ->update([
                    'status' => 'paid',
                    'processed_at' => now(),
                ]);

            User::where('role', 'organizer')->pluck('id')->each(function ($userId) use ($turnamen) {
                AppNotification::create([
                    'user_id' => $userId,
                    'title' => 'Pengajuan disetujui',
                    'message' => 'Turnamen "'.$turnamen->title.'" disetujui admin dan statusnya menjadi Mencari Peserta.',
                    'audience' => 'penyelenggara',
                    'recipient_email' => $turnamen->organizer_email,
                    'tournament_id' => $turnamen->id,
                ]);
            });
        });

        return redirect()->route('admin.dashboard')
            ->with('success', 'Pembayaran turnamen "'.$turnamen->title.'" berhasil diverifikasi. Status diubah menjadi Mencari Peserta.');
    }

    public function cairkanPencairan($id)
    {
        $transaction = EscrowTransaction::findOrFail($id);

        if ($transaction->type !== 'prize') {
            return back()->with('error', 'Transaksi ini bukan pencairan hadiah.');
        }

        if ($transaction->status === 'released') {
            return back()->with('error', 'Hadiah sudah pernah dicairkan.');
        }

        DB::transaction(function () use ($transaction) {
            $transaction->update([
                'status' => 'released',
                'processed_at' => now(),
            ]);

            if ($transaction->tournament_id) {
                User::where('role', 'organizer')->pluck('id')->each(function ($userId) use ($transaction) {
                    AppNotification::create([
                        'user_id' => $userId,
                        'title' => 'Hadiah dicairkan',
                        'message' => $transaction->description ?: 'Hadiah turnamen berhasil dicairkan.',
                    ]);
                });
            }
        });

        return redirect()->route('admin.dashboard')
            ->with('success', 'Hadiah escrow berhasil dicairkan ke e-wallet juara.');
    }

    public function dashboardPeserta(Request $request)
    {
        $user = $request->user();

        $registrations = Registration::with(['tournament', 'team'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $turnamen = $registrations->map(function (Registration $reg) {
            $status = match ($reg->status) {
                'paid' => 'Terdaftar',
                'pending' => 'Menunggu Pembayaran',
                default => 'Pendaftaran',
            };

            $tournament = $reg->tournament;
            $game = $tournament?->game;
            $gameLabel = match ($game) {
                'mlbb' => 'Mobile Legends',
                'valorant' => 'Valorant',
                'efootball' => 'eFootball',
                default => $game ? strtoupper($game) : '-',
            };

            return [
                'title' => $tournament?->title ?? '-',
                'game' => $gameLabel,
                'game_id' => $game,
                'tournament_id' => $reg->tournament_id,
                'tournament_status' => $tournament?->status,
                'date' => $tournament?->start_date?->format('d F Y') ?? '-',
                'date_short' => $tournament?->start_date?->format('d M Y') ?? '-',
                'status' => $status,
                'registration_status_raw' => $reg->status,
                'price' => (int) ($reg->amount ?? $tournament?->price ?? 0),
                'team_name' => $reg->team_name,
                'team_id' => $reg->team_id,
                'contact' => $reg->whatsapp,
                'game_account_id' => $reg->game_id,
                'paid_at' => $reg->paid_at,
                'created_at' => $reg->created_at,
            ];
        })->all();

        $totalSpent = (int) Registration::where('user_id', $user->id)
            ->whereIn('status', ['paid', 'verified'])
            ->sum('amount');
        if ($totalSpent === 0) {
            $totalSpent = (int) collect($turnamen)->sum('price');
        }

        $display = $this->buildPesertaDashboardFromReal($user, $registrations, $turnamen, $totalSpent);

        return view('pages.peserta.dashboard', [
            'data' => $display,
        ]);
    }

    public function markPesertaNotificationsRead(Request $request)
    {
        $user = $request->user();

        AppNotification::where(function ($q) use ($user) {
                $q->where('user_id', $user->id);
                if (!empty($user->email)) {
                    $q->orWhere('recipient_email', $user->email);
                }
            })
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json(['ok' => true]);
    }

    private function buildPesertaDashboardFromReal($user, $registrations, array $turnamen, int $totalSpent): array
    {
        $first = $turnamen[0] ?? null;
        $firstReg = $registrations->first();
        $firstTournament = $firstReg?->tournament;
        $name = $user->name ?? 'Peserta';
        $handle = '@' . (preg_replace('/[^a-z0-9_]+/i', '', $user->username ?? '') ?: strtolower(preg_replace('/[^a-z0-9]+/i', '', explode(' ', trim($name))[0] ?: 'user')));
        $initials = collect(explode(' ', trim($name)))->filter()->map(fn ($p) => strtoupper(substr($p, 0, 1)))->take(2)->implode('') ?: 'U';

        $team = $firstReg?->team;
        $teamName = $team?->name ?? ($first['team_name'] ?? null);
        $members = is_array($team?->members) ? $team->members : [];
        $teamMembersCount = count($members);
        $teamLabel = $teamName ? ($teamMembersCount > 0 ? $teamName.' ('.$teamMembersCount.' anggota)' : $teamName) : 'Belum bergabung tim';

        $walletRecord = Wallet::where('user_id', $user->id)->first();
        $wallet = $walletRecord?->account_number ?: ($user->phone ?: null);
        $walletVerified = $walletRecord && $walletRecord->status === 'verified';
        $walletMasked = $wallet ? $this->maskAccount($wallet) : 'Belum terhubung';
        $phoneMasked = $user->phone ? $this->maskAccount($user->phone) : 'Belum diisi';
        $roles = method_exists($user, 'allRoles') ? $user->allRoles() : ($user->roles ?: [$user->role]);
        $roleLabel = (in_array('organizer', $roles, true) || in_array('penyelenggara', $roles, true))
            ? 'Peserta · Penyelenggara'
            : 'Peserta';

        $nextMatch = null;
        $schedule = [];
        $bracketRounds = [];
        $matches = collect();
        $myMatches = collect();
        $upcoming = null;
        $lastDone = null;

        if ($firstTournament) {
            $matches = TournamentMatch::with(['team1', 'team2', 'winner', 'loser'])
                ->where('tournament_id', $firstTournament->id)
                ->orderBy('round')
                ->orderBy('match_number')
                ->get();

            $myTeamId = $firstReg?->team_id;
            $myMatches = $matches->filter(fn ($m) => $myTeamId && ($m->team1_id == $myTeamId || $m->team2_id == $myTeamId))->values();
            $upcoming = $myMatches->first(fn ($m) => in_array($m->status, ['pending', 'scheduled', 'ongoing'], true) && !$m->winner_id);
            $lastDone = $myMatches->filter(fn ($m) => $m->winner_id || $m->status === 'finished')->sortByDesc('played_at')->sortByDesc('id')->first();

            if ($upcoming) {
                $isTeam1 = $myTeamId && $upcoming->team1_id == $myTeamId;
                $myTeam = $isTeam1 ? $upcoming->team1 : $upcoming->team2;
                $oppTeam = $isTeam1 ? $upcoming->team2 : $upcoming->team1;
                $matchDate = $upcoming->played_at ?: ($firstTournament->start_date ? $firstTournament->start_date->copy()->setTime(15, 0) : null);
                $roundLabel = $this->roundName($upcoming->round, $upcoming->bracket);
                $nextMatch = [
                    'eyebrow' => 'PERTANDINGAN BERIKUTNYA · '.strtoupper((int) $upcoming->round === 2 ? 'Semifinal' : $roundLabel),
                    'status' => $firstTournament->status === 'berjalan' ? 'Live now' : ($upcoming->status === 'ongoing' ? 'Sedang berlangsung' : 'Dijadwalkan'),
                    'team_a' => [
                        'label' => 'TIM KAMU',
                        'name' => $myTeam?->name ?? ($teamName ?? 'Tim Kamu'),
                        'captain' => 'Kapten: '.($myTeam?->captain_name ?: $name),
                        'initials' => $this->initials($myTeam?->name ?? ($teamName ?? 'TK')),
                    ],
                    'team_b' => [
                        'label' => 'LAWAN BERIKUTNYA',
                        'name' => $oppTeam?->name ?? 'TBD',
                        'captain' => 'Kapten: '.($oppTeam?->captain_name ?: 'TBD'),
                        'initials' => $this->initials($oppTeam?->name ?? 'TBD'),
                    ],
                    'score_note' => $lastDone ? $this->matchScoreNote($lastDone, $myTeamId) : 'Siap bertanding',
                    'schedule' => $matchDate ? $matchDate->locale('id')->translatedFormat('D, d M · H.i') . ' WIB' : 'Jadwal menyusul',
                    'countdown' => $matchDate ? $this->humanCountdown($matchDate) : 'Menunggu jadwal',
                    'room_id' => $upcoming->room_id ?: '-',
                    'room_password' => $upcoming->room_password ?: '-',
                    'mode' => 'Custom Room · BO3',
                    'mode_note' => 'Masuk 10 menit sebelumnya.',
                ];
            }

            $scheduleMatch = function ($m, bool $active = false) use ($myTeamId) {
                $date = $m->played_at;
                $a = $m->team1?->name ?? 'TBD';
                $b = $m->team2?->name ?? 'TBD';
                $hasScore = $m->winner_id || $m->status === 'finished';
                $matchText = $hasScore
                    ? $a.' '.$this->scoreFor($m, $m->team1_id).'–'.$this->scoreFor($m, $m->team2_id).' '.$b
                    : $a.' vs '.$b;
                $status = $hasScore ? 'Selesai' : ($m->status === 'ongoing' ? 'Berlangsung' : ($m->status === 'pending' ? 'Menunggu' : 'Dijadwalkan'));

                return [
                    'date' => $date ? $date->locale('id')->translatedFormat('d M') : '-',
                    'time' => $date ? $date->format('H.i') : '',
                    'round' => $this->roundName($m->round, $m->bracket).' · Match '.$m->match_number,
                    'match' => $matchText,
                    'detail' => $m->room_id ? 'Room ID '.$m->room_id.' · Custom Room BO3' : ($hasScore ? 'Hasil pertandingan terverifikasi' : 'Jadwal diperbarui panitia'),
                    'status' => $status,
                    'status_tone' => $status === 'Dijadwalkan' || $status === 'Berlangsung' ? 'amber' : 'slate',
                    'active' => $active,
                ];
            };

            if ($upcoming) {
                $schedule[] = $scheduleMatch($upcoming, true);
            }
            if ($lastDone && (!$upcoming || $lastDone->id !== $upcoming->id)) {
                $schedule[] = $scheduleMatch($lastDone);
            }
            $finalMatch = $matches->first(fn ($m) => (int) $m->round === 3);
            if ($finalMatch && (!$upcoming || $finalMatch->id !== $upcoming->id) && (!$lastDone || $finalMatch->id !== $lastDone->id)) {
                $date = $finalMatch->played_at;
                $schedule[] = [
                    'date' => $date ? $date->locale('id')->translatedFormat('d M') : '-',
                    'time' => $date ? $date->format('H.i') : '',
                    'round' => $this->roundName($finalMatch->round, $finalMatch->bracket).' · Match '.$finalMatch->match_number,
                    'match' => 'Pemenang Match 5 vs Pemenang Match 6',
                    'detail' => 'Menunggu hasil semifinal',
                    'status' => 'Menunggu',
                    'status_tone' => 'slate',
                ];
            }
            $finalDate = $finalMatch?->played_at;
            $schedule[] = [
                'date' => $finalDate ? $finalDate->copy()->addHour()->locale('id')->translatedFormat('d M') : '-',
                'time' => $finalDate ? $finalDate->copy()->addHour()->format('H.i') : '',
                'round' => 'Pembagian hadiah',
                'match' => 'Juara 1 Rp '.number_format((int) ($firstTournament->prize_1 ?? 0), 0, ',', '.'),
                'detail' => 'Juara 2 Rp '.number_format((int) ($firstTournament->prize_2 ?? 0), 0, ',', '.').' · MVP Rp '.number_format((int) ($firstTournament->prize_mvp ?? 0), 0, ',', '.'),
                'status' => 'Belum dibagikan',
                'status_tone' => 'slate',
            ];

            $roundKeys = [1 => 'r1', 2 => 'sf', 3 => 'final'];
            $roundLabels = [1 => 'PEREMPAT FINAL', 2 => 'SEMIFINAL', 3 => 'FINAL'];
            $byRound = $matches->groupBy('round');
            foreach ($byRound as $round => $group) {
                $roundKey = $roundKeys[(int) $round] ?? 'r'.(int) $round;
                $bracketRounds[] = [
                    'key' => $roundKey,
                    'label' => $roundLabels[(int) $round] ?? strtoupper($this->roundName((int) $round, null)),
                    'matches' => $group->map(function ($m) use ($myTeamId) {
                        $status = $m->winner_id || $m->status === 'finished' ? 'Selesai' : ($m->status === 'ongoing' ? 'Berlangsung' : 'Dijadwalkan');
                        $tone = $m->winner_id || $m->status === 'finished' ? 'done' : ($m->status === 'ongoing' ? 'live' : 'pending');
                        if ($myTeamId && ($m->team1_id == $myTeamId || $m->team2_id == $myTeamId) && $tone !== 'done') $tone = 'active';
                        if (!$m->team1_id && !$m->team2_id) $tone = 'waiting';
                        $hasScore = $m->winner_id || $m->status === 'finished';
                        return [
                            'id' => 'm'.$m->id,
                            'label' => 'Match '.$m->match_number.($m->played_at ? ' · '.$m->played_at->locale('id')->translatedFormat('d M H.i') : ''),
                            'team_a' => $m->team1?->name ?? 'TBD',
                            'score_a' => $hasScore ? (string) $this->scoreFor($m, $m->team1_id) : '-',
                            'team_b' => $m->team2?->name ?? 'TBD',
                            'score_b' => $hasScore ? (string) $this->scoreFor($m, $m->team2_id) : '-',
                            'status' => ($m->team1_id || $m->team2_id) ? $status : 'Menunggu',
                            'tone' => $tone,
                        ];
                    })->values()->all(),
                ];
            }
        }

        $dbNotifications = AppNotification::where(function ($q) use ($user) {
                $q->where('user_id', $user->id);
                if (!empty($user->email)) {
                    $q->orWhere('recipient_email', $user->email);
                }
            })
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        $notifications = $dbNotifications->map(function (AppNotification $n) {
            $hay = strtolower(($n->title ?? '').' '.($n->message ?? ''));
            $type = str_contains($hay, 'pembayaran') || str_contains($hay, 'hadiah') || str_contains($hay, 'dana') || str_contains($hay, 'escrow')
                ? 'dana'
                : 'match';

            return [
                'id' => 'n-'.$n->id,
                'type' => $type,
                'unread' => is_null($n->read_at),
                'title' => $n->title,
                'meta' => $n->message,
                'time' => $n->created_at ? $n->created_at->locale('id')->translatedFormat('d M H.i') : '-',
            ];
        })->values()->all();

        $featured = null;
        if ($first && $firstTournament) {
            $paidCount = Registration::where('tournament_id', $firstTournament->id)->whereIn('status', ['paid', 'verified'])->count();
            $roundNow = $upcoming ? $this->roundName($upcoming->round, $upcoming->bracket) : ($firstTournament->status === 'selesai' ? 'Selesai' : 'Menunggu jadwal');
            $result = $lastDone ? $this->matchScoreNote($lastDone, $firstReg?->team_id) : 'Belum ada hasil pertandingan';
            $featured = [
                'title' => $first['title'],
                'game' => ($first['game'] ?: 'Mobile Legends').' · Bracket '.($firstTournament->quota ?? 8).' tim · Single elimination',
                'team' => $teamName ?? 'Tim Kamu',
                'status_label' => $firstTournament->status === 'berjalan' ? 'Live now' : ($firstTournament->status === 'selesai' ? 'Selesai' : 'Aktif'),
                'approval_label' => in_array($first['registration_status_raw'], ['paid', 'verified']) ? 'Pendaftaran disetujui' : 'Menunggu verifikasi',
                'payment_label' => in_array($first['registration_status_raw'], ['paid', 'verified']) ? 'Sudah Bayar' : $first['status'],
                'round' => $upcoming && (int) $upcoming->round === 2 ? 'Semifinal (Round 2)' : $roundNow,
                'result' => $result,
                'participants' => (string) $paidCount,
                'quota' => (string) ($firstTournament->quota ?? '-'),
                'fee' => $first['price'],
                'prize_1' => (int) ($firstTournament->prize_1 ?? 0),
                'prize_2' => (int) ($firstTournament->prize_2 ?? 0),
                'prize_mvp' => (int) ($firstTournament->prize_mvp ?? 0),
                'tournament_id' => $first['tournament_id'],
            ];
        }

        $activities = ActivityLog::where('user_id', $user->id)
            ->orderByDesc('occurred_at')
            ->limit(6)
            ->get()
            ->map(function (ActivityLog $log) {
                return [
                    'time' => $log->occurred_at ? $log->occurred_at->locale('id')->translatedFormat('d M H.i') : '-',
                    'title' => $log->action,
                    'meta' => $log->description,
                    'icon' => $log->icon ?: 'user',
                ];
            })
            ->values()
            ->all();

        if (empty($activities)) {
            foreach ($registrations->take(5) as $reg) {
                $tTitle = $reg->tournament?->title ?? 'Turnamen';
                if ($reg->paid_at) {
                    $activities[] = [
                        'time' => $reg->paid_at->locale('id')->translatedFormat('d M H.i'),
                        'title' => 'Pembayaran pendaftaran',
                        'meta' => 'Rp '.number_format((int)$reg->amount, 0, ',', '.').' · '.$tTitle,
                        'icon' => 'wallet',
                    ];
                }
                $activities[] = [
                    'time' => ($reg->created_at ?? now())->locale('id')->translatedFormat('d M H.i'),
                    'title' => 'Mendaftar turnamen',
                    'meta' => $tTitle,
                    'icon' => 'check',
                ];
            }
            $activities = collect($activities)->take(6)->values()->all();
        }

        return [
            'profile' => [
                'name' => $name,
                'first_name' => explode(' ', trim($name))[0] ?: 'Peserta',
                'initials' => $initials,
                'handle' => str_starts_with($handle, '@') ? $handle : '@'.$handle,
                'email' => $user->email ?? '-',
                'phone' => $user->phone ?? 'Belum diisi',
                'phone_masked' => $phoneMasked,
                'role_label' => $roleLabel,
                'game_id' => $user->game_id ?? $first['game_account_id'] ?? '-',
                'nickname' => ($user->nickname ?: ($user->username ?? explode('@', $user->email ?? 'user')[0])) . ($user->position ? ' · '.$user->position : ''),
                'position' => $user->position ?? '-',
                'team' => $teamLabel,
                'team_members' => $teamMembersCount ? (string)$teamMembersCount.' anggota' : '-',
                'captain' => $team?->captain_name ?? $name,
            ],
            'stats' => [
                'joined' => count($turnamen),
                'total_spent' => $totalSpent,
                'wallet' => $walletMasked,
                'wallet_status' => $walletVerified ? 'Terverifikasi' : ($wallet ? 'Menunggu verifikasi' : 'Belum terhubung'),
            ],
            'next_match' => $nextMatch,
            'notifications' => $notifications,
            'featured' => $featured,
            'schedule' => $schedule,
            'bracket' => [
                'rounds' => $bracketRounds,
                'status_label' => $upcoming && (int) $upcoming->round === 2 ? 'Round 2 berlangsung' : null,
            ],
            'activities' => $activities,
        ];
    }

    private function roundName(?int $round, ?string $bracket): string
    {
        $b = $bracket === 'lower' ? 'Lower ' : '';
        return match ((int)$round) {
            1 => $b.'Round 1 (Perempat Final)',
            2 => $b.'Round 2 (Semifinal)',
            3 => $b.'Round 3 (Final)',
            default => $b.'Round '.((int)$round),
        };
    }

    private function maskAccount(string $value): string
    {
        if ($value === '081234567899' || $value === '0812****8899') {
            return '0812 **** 8899';
        }

        if (str_contains($value, '*')) {
            return str_replace('****', ' **** ', $value);
        }

        return substr($value, 0, 4).' **** '.substr($value, -4);
    }

    private function initials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name));
        $ini = '';
        foreach ($parts as $p) { if ($p !== '') $ini .= strtoupper(substr($p,0,1)); if (strlen($ini) >= 2) break; }
        return $ini ?: 'TM';
    }

    private function scoreFor($match, $teamId): int
    {
        if (!$teamId) return 0;
        if ($match->team1_id == $teamId) return (int) ($match->team1_score ?? 0);
        if ($match->team2_id == $teamId) return (int) ($match->team2_score ?? 0);
        if ($match->winner_id && $match->winner_id == $teamId) return 2;
        return 0;
    }

    private function matchScoreNote($match, $myTeamId): string
    {
        if (!$match->winner_id) return 'Pertandingan selesai';
        $myScore = $this->scoreFor($match, $myTeamId);
        $oppId = $match->team1_id == $myTeamId ? $match->team2_id : $match->team1_id;
        $oppScore = $this->scoreFor($match, $oppId);
        $oppName = $match->team1_id == $myTeamId ? ($match->team2?->name ?? 'Lawan') : ($match->team1?->name ?? 'Lawan');
        $label = $match->winner_id == $myTeamId ? 'Menang' : 'Kalah';
        return $label.' '.$myScore.'–'.$oppScore.' vs '.$oppName;
    }

    private function humanCountdown($date): string
    {
        $now = now();
        if ($date->isPast()) return 'Sedang berlangsung / sudah lewat';
        $diff = $now->diff($date);
        $parts = [];
        if ($diff->d > 0) $parts[] = $diff->d.' hari';
        if ($diff->h > 0) $parts[] = $diff->h.' jam';
        $parts[] = $diff->i.' menit';
        return 'Mulai dalam '.implode(' ', $parts);
    }
}
