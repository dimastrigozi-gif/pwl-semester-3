<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\EscrowTransaction;
use App\Models\Registration;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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
            'juara_3' => 'Radiant Squad',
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
            'juara_3' => 'Radiant Squad',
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
                    'price' => (int) ($t->price ?? 0),
                    'prize_pool' => (int) ($t->pool_prize ?? 0),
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
                    'prizes' => $this->rincianHadiah((int) ($t->pool_prize ?? 0), $finished ? $pemenang : []),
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
            'juara_3' => 'Radiant Squad',
            'mvp' => 'Reza "Viper"',
        ];

        $status = $t->status ?? 'upcoming';
        $finished = $status === 'selesai';
        $date = $t->start_date ? $t->start_date->copy() : Carbon::today();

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
            'price' => (int) ($t->price ?? 0),
            'prize_pool' => (int) ($t->pool_prize ?? 0),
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
            'prizes' => $this->rincianHadiah((int) ($t->pool_prize ?? 0), $finished ? $pemenang : []),
            'package' => $t->package ?? 'reguler',
            'is_spotlight' => ($t->package ?? 'reguler') !== 'reguler',
            'organizer_name' => $t->organizer_name ?: 'ArenaHub',
            'organizer_email' => $t->organizer_email,
            'prize_1' => $t->prize_1,
            'prize_2' => $t->prize_2,
            'prize_mvp' => $t->prize_mvp,
            'commission' => $t->commission,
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
        $komponen = [
            ['key' => 'juara_1', 'label' => 'Juara 1', 'percent' => 50],
            ['key' => 'juara_2', 'label' => 'Juara 2', 'percent' => 22],
            ['key' => 'juara_3', 'label' => 'Juara 3', 'percent' => 12],
            ['key' => 'mvp', 'label' => 'MVP', 'percent' => 6],
            ['key' => 'komisi', 'label' => 'Komisi', 'percent' => 5],
            ['key' => 'admin', 'label' => 'Admin', 'percent' => 5],
        ];

        return array_map(function ($item) use ($pool, $pemenang) {
            return [
                'key' => $item['key'],
                'label' => $item['label'],
                'percent' => $item['percent'],
                'amount' => (int) round($pool * $item['percent'] / 100),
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
            'user@arenahub.id' => [
                'name' => 'Budi Santoso',
                'email' => 'user@arenahub.id',
                'role' => 'peserta',
                'roles' => ['peserta', 'organizer'],
                'redirect' => 'home',
            ],
        ];
    }

    public function signInForm()
    {
        return view('pages.signin');
    }

    public function signIn(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        $email = strtolower(trim($request->email));

        if (Auth::attempt(['email' => $email, 'password' => $request->password])) {
            $request->session()->regenerate();

            $user = Auth::user();
            $roles = $user->roles ?: [$user->role];

            $request->session()->put('user', [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'roles' => $roles,
            ]);

            if ($user->role === 'super_admin') {
                return redirect()->route('admin.dashboard');
            }

            if ($user->role === 'organizer') {
                return redirect()->route('organizer.dashboard');
            }

            return redirect()->route('home');
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->withInput();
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

        $registrations = Registration::with('tournament')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $turnamen = $registrations->map(function (Registration $reg) {
            $status = match ($reg->status) {
                'paid' => 'Terdaftar',
                'pending' => 'Menunggu Pembayaran',
                default => 'Pendaftaran',
            };

            return [
                'title' => $reg->tournament?->title ?? '-',
                'game' => strtoupper($reg->tournament?->game ?? '-'),
                'game_id' => $reg->tournament?->game,
                'tournament_id' => $reg->tournament_id,
                'tournament_status' => $reg->tournament?->status,
                'date' => $reg->tournament?->start_date?->format('d F Y') ?? '-',
                'status' => $status,
                'price' => (int) ($reg->tournament?->price ?? 0),
                'team_name' => $reg->team_name,
                'contact' => $reg->whatsapp,
            ];
        })->all();

        $riwayat = EscrowTransaction::where('type', 'prize')
            ->where('status', 'released')
            ->latest()
            ->limit(5)
            ->get()
            ->map(function (EscrowTransaction $tx) {
                return [
                    'turnamen' => $tx->tournament?->title ?? '-',
                    'juara' => 'Pemenang',
                    'hadiah' => $tx->amount,
                    'tanggal' => $tx->processed_at?->format('d M Y') ?? $tx->created_at->format('d M Y'),
                    'status' => 'Dibayar',
                ];
            })->all();

        return view('pages.peserta.dashboard', [
            'data' => [
                'profil' => [
                    'nama' => $user->name,
                    'email' => $user->email,
                    'poin' => 1240,
                    'level' => 'Silver',
                ],
                'ewallet' => ['status' => 'Terverifikasi', 'provider' => 'OVO', 'saldo' => 350000, 'nomor' => '0812 **** 8899'],
                'turnamen' => $turnamen,
                'riwayat' => $riwayat,
            ],
        ]);
    }

    public function dashboardUser(Request $request)
    {
        $user = $request->user();

        $joinedCount = Registration::where('user_id', $user->id)->count();
        $organizedCount = Tournament::where('organizer_id', $user->id)->count();

        return view('pages.dashboard-user', [
            'user' => $user,
            'canOrganize' => $user->hasRole('organizer'),
            'joinedCount' => $joinedCount,
            'organizedCount' => $organizedCount,
        ]);
    }
}
