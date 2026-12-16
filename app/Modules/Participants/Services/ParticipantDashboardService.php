<?php

namespace App\Modules\Participants\Services;

use App\Modules\ActivityLogs\Models\ActivityLog;
use App\Modules\Authentication\Models\User;
use App\Modules\Matches\Models\TournamentMatch;
use App\Modules\Notifications\Models\AppNotification;
use App\Modules\Notifications\Services\NotificationService;
use App\Modules\Payments\Models\Wallet;
use App\Modules\Registrations\Models\Registration;
use Illuminate\Support\Collection;

/**
 * Menyusun seluruh data tampilan dashboard peserta.
 * Memisahkan proses pengambilan relasi, perhitungan statistik, jadwal,
 * bracket, notifikasi, dan aktivitas dari controller agar controller tetap ringkas.
 */
class ParticipantDashboardService
{
    public function __construct(
        private NotificationService $notifications,
    ) {}

    /**
     * Menyiapkan data dashboard peserta berdasarkan pendaftaran milik user.
     */
    public function dashboardData(User $user): array
    {
        $registrations = Registration::with(['tournament', 'team'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $turnamen = $registrations->map(function (Registration $registration) {
            $status = match ($registration->status) {
                'paid' => 'Terdaftar',
                'pending' => 'Menunggu Pembayaran',
                default => 'Pendaftaran',
            };

            $tournament = $registration->tournament;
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
                'tournament_id' => $registration->tournament_id,
                'tournament_status' => $tournament?->status,
                'date' => $tournament?->start_date?->format('d F Y') ?? '-',
                'date_short' => $tournament?->start_date?->format('d M Y') ?? '-',
                'status' => $status,
                'registration_status_raw' => $registration->status,
                'price' => (int) ($registration->amount ?? $tournament?->price ?? 0),
                'team_name' => $registration->team_name,
                'team_id' => $registration->team_id,
                'contact' => $registration->whatsapp,
                'game_account_id' => $registration->game_id,
                'paid_at' => $registration->paid_at,
                'created_at' => $registration->created_at,
            ];
        })->all();

        $totalSpent = (int) Registration::where('user_id', $user->id)
            ->whereIn('status', ['paid', 'verified'])
            ->sum('amount');
        if ($totalSpent === 0) {
            $totalSpent = (int) collect($turnamen)->sum('price');
        }

        return $this->buildFromRealData($user, $registrations, $turnamen, $totalSpent);
    }

    /**
     * Menggabungkan profil, statistik, pertandingan, bracket, notifikasi, dan aktivitas.
     */
    private function buildFromRealData(User $user, Collection $registrations, array $turnamen, int $totalSpent): array
    {
        $first = $turnamen[0] ?? null;
        $firstReg = $registrations->first();
        $firstTournament = $firstReg?->tournament;
        $name = $user->name ?? 'Peserta';
        $handle = '@'.(preg_replace('/[^a-z0-9_]+/i', '', $user->username ?? '') ?: strtolower(preg_replace('/[^a-z0-9]+/i', '', explode(' ', trim($name))[0] ?: 'user')));
        $initials = collect(explode(' ', trim($name)))->filter()->map(fn ($part) => strtoupper(substr($part, 0, 1)))->take(2)->implode('') ?: 'U';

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
            ? 'Peserta Â· Penyelenggara'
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
            $myMatches = $matches->filter(fn ($match) => $myTeamId && ($match->team1_id == $myTeamId || $match->team2_id == $myTeamId))->values();
            $upcoming = $myMatches->first(fn ($match) => in_array($match->status, ['pending', 'scheduled', 'ongoing'], true) && ! $match->winner_id);
            $lastDone = $myMatches->filter(fn ($match) => $match->winner_id || $match->status === 'finished')->sortByDesc('played_at')->sortByDesc('id')->first();

            if ($upcoming) {
                $isTeam1 = $myTeamId && $upcoming->team1_id == $myTeamId;
                $myTeam = $isTeam1 ? $upcoming->team1 : $upcoming->team2;
                $oppTeam = $isTeam1 ? $upcoming->team2 : $upcoming->team1;
                $matchDate = $upcoming->played_at ?: ($firstTournament->start_date ? $firstTournament->start_date->copy()->setTime(15, 0) : null);
                $roundLabel = $this->roundName($upcoming->round, $upcoming->bracket);
                $nextMatch = [
                    'eyebrow' => 'PERTANDINGAN BERIKUTNYA Â· '.strtoupper((int) $upcoming->round === 2 ? 'Semifinal' : $roundLabel),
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
                    'schedule' => $matchDate ? $matchDate->locale('id')->translatedFormat('D, d M Â· H.i').' WIB' : 'Jadwal menyusul',
                    'countdown' => $matchDate ? $this->humanCountdown($matchDate) : 'Menunggu jadwal',
                    'room_id' => $upcoming->room_id ?: '-',
                    'room_password' => $upcoming->room_password ?: '-',
                    'mode' => 'Custom Room Â· BO3',
                    'mode_note' => 'Masuk 10 menit sebelumnya.',
                ];
            }

            $scheduleMatch = function ($match, bool $active = false) use ($myTeamId) {
                $date = $match->played_at;
                $teamA = $match->team1?->name ?? 'TBD';
                $teamB = $match->team2?->name ?? 'TBD';
                $hasScore = $match->winner_id || $match->status === 'finished';
                $matchText = $hasScore
                    ? $teamA.' '.$this->scoreFor($match, $match->team1_id).'â€“'.$this->scoreFor($match, $match->team2_id).' '.$teamB
                    : $teamA.' vs '.$teamB;
                $status = $hasScore ? 'Selesai' : ($match->status === 'ongoing' ? 'Berlangsung' : ($match->status === 'pending' ? 'Menunggu' : 'Dijadwalkan'));

                return [
                    'date' => $date ? $date->locale('id')->translatedFormat('d M') : '-',
                    'time' => $date ? $date->format('H.i') : '',
                    'round' => $this->roundName($match->round, $match->bracket).' Â· Match '.$match->match_number,
                    'match' => $matchText,
                    'detail' => $match->room_id ? 'Room ID '.$match->room_id.' Â· Custom Room BO3' : ($hasScore ? 'Hasil pertandingan terverifikasi' : 'Jadwal diperbarui panitia'),
                    'status' => $status,
                    'status_tone' => $status === 'Dijadwalkan' || $status === 'Berlangsung' ? 'amber' : 'slate',
                    'active' => $active,
                ];
            };

            if ($upcoming) {
                $schedule[] = $scheduleMatch($upcoming, true);
            }
            if ($lastDone && (! $upcoming || $lastDone->id !== $upcoming->id)) {
                $schedule[] = $scheduleMatch($lastDone);
            }
            $finalMatch = $matches->first(fn ($match) => (int) $match->round === 3);
            if ($finalMatch && (! $upcoming || $finalMatch->id !== $upcoming->id) && (! $lastDone || $finalMatch->id !== $lastDone->id)) {
                $date = $finalMatch->played_at;
                $schedule[] = [
                    'date' => $date ? $date->locale('id')->translatedFormat('d M') : '-',
                    'time' => $date ? $date->format('H.i') : '',
                    'round' => $this->roundName($finalMatch->round, $finalMatch->bracket).' Â· Match '.$finalMatch->match_number,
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
                'detail' => 'Juara 2 Rp '.number_format((int) ($firstTournament->prize_2 ?? 0), 0, ',', '.').' Â· MVP Rp '.number_format((int) ($firstTournament->prize_mvp ?? 0), 0, ',', '.'),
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
                    'matches' => $group->map(function ($match) use ($myTeamId) {
                        $status = $match->winner_id || $match->status === 'finished' ? 'Selesai' : ($match->status === 'ongoing' ? 'Berlangsung' : 'Dijadwalkan');
                        $tone = $match->winner_id || $match->status === 'finished' ? 'done' : ($match->status === 'ongoing' ? 'live' : 'pending');
                        if ($myTeamId && ($match->team1_id == $myTeamId || $match->team2_id == $myTeamId) && $tone !== 'done') {
                            $tone = 'active';
                        }
                        if (! $match->team1_id && ! $match->team2_id) {
                            $tone = 'waiting';
                        }
                        $hasScore = $match->winner_id || $match->status === 'finished';

                        return [
                            'id' => 'm'.$match->id,
                            'label' => 'Match '.$match->match_number.($match->played_at ? ' Â· '.$match->played_at->locale('id')->translatedFormat('d M H.i') : ''),
                            'team_a' => $match->team1?->name ?? 'TBD',
                            'score_a' => $hasScore ? (string) $this->scoreFor($match, $match->team1_id) : '-',
                            'team_b' => $match->team2?->name ?? 'TBD',
                            'score_b' => $hasScore ? (string) $this->scoreFor($match, $match->team2_id) : '-',
                            'status' => ($match->team1_id || $match->team2_id) ? $status : 'Menunggu',
                            'tone' => $tone,
                        ];
                    })->values()->all(),
                ];
            }
        }

        $dbNotifications = $this->notifications->forUser($user, 10);

        $notifications = $dbNotifications->map(function (AppNotification $notification) {
            $haystack = strtolower(($notification->title ?? '').' '.($notification->message ?? ''));
            $type = str_contains($haystack, 'pembayaran') || str_contains($haystack, 'hadiah') || str_contains($haystack, 'dana') || str_contains($haystack, 'escrow')
                ? 'dana'
                : 'match';

            return [
                'id' => 'n-'.$notification->id,
                'type' => $type,
                'unread' => is_null($notification->read_at),
                'title' => $notification->title,
                'meta' => $notification->message,
                'time' => $notification->created_at ? $notification->created_at->locale('id')->translatedFormat('d M H.i') : '-',
            ];
        })->values()->all();

        $featured = null;
        if ($first && $firstTournament) {
            $paidCount = Registration::where('tournament_id', $firstTournament->id)->whereIn('status', ['paid', 'verified'])->count();
            $roundNow = $upcoming ? $this->roundName($upcoming->round, $upcoming->bracket) : ($firstTournament->status === 'selesai' ? 'Selesai' : 'Menunggu jadwal');
            $result = $lastDone ? $this->matchScoreNote($lastDone, $firstReg?->team_id) : 'Belum ada hasil pertandingan';
            $featured = [
                'title' => $first['title'],
                'game' => ($first['game'] ?: 'Mobile Legends').' Â· Bracket '.($firstTournament->quota ?? 8).' tim Â· Single elimination',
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
            foreach ($registrations->take(5) as $registration) {
                $tournamentTitle = $registration->tournament?->title ?? 'Turnamen';
                if ($registration->paid_at) {
                    $activities[] = [
                        'time' => $registration->paid_at->locale('id')->translatedFormat('d M H.i'),
                        'title' => 'Pembayaran pendaftaran',
                        'meta' => 'Rp '.number_format((int) $registration->amount, 0, ',', '.').' Â· '.$tournamentTitle,
                        'icon' => 'wallet',
                    ];
                }
                $activities[] = [
                    'time' => ($registration->created_at ?? now())->locale('id')->translatedFormat('d M H.i'),
                    'title' => 'Mendaftar turnamen',
                    'meta' => $tournamentTitle,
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
                'nickname' => ($user->nickname ?: ($user->username ?? explode('@', $user->email ?? 'user')[0])).($user->position ? ' Â· '.$user->position : ''),
                'position' => $user->position ?? '-',
                'team' => $teamLabel,
                'team_members' => $teamMembersCount ? (string) $teamMembersCount.' anggota' : '-',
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

    /**
     * Menentukan nama babak dari nomor ronde dan bracket.
     */
    private function roundName(?int $round, ?string $bracket): string
    {
        $prefix = $bracket === 'lower' ? 'Lower ' : '';

        return match ((int) $round) {
            1 => $prefix.'Round 1 (Perempat Final)',
            2 => $prefix.'Round 2 (Semifinal)',
            3 => $prefix.'Round 3 (Final)',
            default => $prefix.'Round '.((int) $round),
        };
    }

    /**
     * Menyamarkan nomor rekening/HP untuk keamanan tampilan.
     */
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

    /**
     * Mengambil dua huruf inisial dari nama tim/pemain.
     */
    private function initials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name));
        $initials = '';
        foreach ($parts as $part) {
            if ($part !== '') {
                $initials .= strtoupper(substr($part, 0, 1));
            }
            if (strlen($initials) >= 2) {
                break;
            }
        }

        return $initials ?: 'TM';
    }

    /**
     * Mengambil skor tim tertentu dari sebuah pertandingan.
     */
    private function scoreFor($match, $teamId): int
    {
        if (! $teamId) {
            return 0;
        }
        if ($match->team1_id == $teamId) {
            return (int) ($match->team1_score ?? 0);
        }
        if ($match->team2_id == $teamId) {
            return (int) ($match->team2_score ?? 0);
        }
        if ($match->winner_id && $match->winner_id == $teamId) {
            return 2;
        }

        return 0;
    }

    /**
     * Menyusun ringkasan hasil pertandingan dari sudut pandang tim peserta.
     */
    private function matchScoreNote($match, $myTeamId): string
    {
        if (! $match->winner_id) {
            return 'Pertandingan selesai';
        }
        $myScore = $this->scoreFor($match, $myTeamId);
        $opponentId = $match->team1_id == $myTeamId ? $match->team2_id : $match->team1_id;
        $opponentScore = $this->scoreFor($match, $opponentId);
        $opponentName = $match->team1_id == $myTeamId ? ($match->team2?->name ?? 'Lawan') : ($match->team1?->name ?? 'Lawan');
        $label = $match->winner_id == $myTeamId ? 'Menang' : 'Kalah';

        return $label.' '.$myScore.'â€“'.$opponentScore.' vs '.$opponentName;
    }

    /**
     * Membuat teks hitung mundur sederhana menuju jadwal pertandingan.
     */
    private function humanCountdown($date): string
    {
        $now = now();
        if ($date->isPast()) {
            return 'Sedang berlangsung / sudah lewat';
        }
        $diff = $now->diff($date);
        $parts = [];
        if ($diff->d > 0) {
            $parts[] = $diff->d.' hari';
        }
        if ($diff->h > 0) {
            $parts[] = $diff->h.' jam';
        }
        $parts[] = $diff->i.' menit';

        return 'Mulai dalam '.implode(' ', $parts);
    }
}
