<?php

namespace Database\Seeders;

use App\Modules\ActivityLogs\Models\ActivityLog;
use App\Modules\Notifications\Models\AppNotification;
use App\Modules\Payments\Models\EscrowTransaction;
use App\Modules\Registrations\Models\Registration;
use App\Modules\Teams\Models\Team;
use App\Modules\Tournaments\Models\Tournament;
use App\Modules\Matches\Models\TournamentMatch;
use App\Modules\Authentication\Models\User;
use App\Modules\Payments\Models\Wallet;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class PesertaDashboardSeeder extends Seeder
{
    public function run(): void
    {
        $at = function (int $day, int $hour, int $minute): Carbon {
            return Carbon::create(2026, 12, $day, $hour, $minute, 0);
        };

        $budi = User::where('email', 'budi.santoso@email.com')->first();
        if (!$budi) {
            $budi = User::where('email', 'user@arenahub.id')->first();
        }

        $profile = [
            'name' => 'Budi Santoso',
            'username' => 'budisantoso',
            'email' => 'budi.santoso@email.com',
            'phone' => '081234567899',
            'game_id' => '21948 3317 (2204)',
            'nickname' => 'WolfBudi',
            'position' => 'Jungler',
            'role' => 'peserta',
            'roles' => ['peserta', 'organizer'],
        ];

        if ($budi) {
            if (!$budi->password) {
                $budi->password = Hash::make('user123');
            }
            $budi->fill($profile)->save();
        } else {
            $profile['password'] = Hash::make('user123');
            $budi = User::create($profile);
        }

        $legacy = User::where('email', 'user@arenahub.id')
            ->where('id', '!=', $budi->id)
            ->first();
        if ($legacy) {
            $legacy->fill([
                'name' => 'Budi Santoso (Legacy)',
                'username' => 'budisantoso_legacy',
                'email' => 'legacy.budi@arenahub.id',
                'role' => 'peserta',
                'roles' => ['peserta'],
            ])->save();
        }

        Wallet::updateOrCreate(
            ['user_id' => $budi->id],
            [
                'provider' => 'ewallet',
                'account_number' => '081234567899',
                'holder_name' => 'Budi Santoso',
                'status' => 'verified',
                'verified_at' => $at(15, 12, 20),
            ]
        );

        $tournament = Tournament::updateOrCreate(
            ['title' => 'MLBB Legends 8 Team'],
            [
                'description' => 'Turnamen Mobile Legends 8 tim format single elimination. Pertandingan online, room dibagikan oleh penyelenggara.',
                'game' => 'mlbb',
                'game_mode' => '5v5',
                'bracket_format' => 'single_elimination',
                'package' => 'reguler',
                'quota' => 8,
                'price' => 150000,
                'platform_fee' => 50000,
                'pool_prize' => 3000000,
                'start_date' => $at(15, 14, 0)->toDateString(),
                'status' => 'berjalan',
                'payment_method' => 'ewallet',
                'payment_account' => '081234567899',
                'verified_by' => 'Super Admin',
                'verified_at' => $at(10, 9, 22),
                'bracket_generated_at' => $at(12, 19, 48),
                'organizer_name' => 'ArenaHub Organizer',
                'organizer_email' => 'organizer@arenahub.id',
                'prize_1' => 1800000,
                'prize_2' => 900000,
                'prize_mvp' => 300000,
            ]
        );

        $teamDefs = [
            ['name' => 'Nusantara Wolves', 'seed' => 1, 'captain' => 'Budi Santoso', 'captain_id' => '21948 3317 (2204)', 'members' => ['WolfBudi (Jungler)', 'Raka (Roamer)', 'Dimas (Gold)', 'Fajar (EXP)', 'Arif (Mid)']],
            ['name' => 'Kraken ID', 'seed' => 2, 'captain' => 'Dion', 'captain_id' => 'KN-9001002', 'members' => ['Dion (Captain)', 'K1', 'K2', 'K3', 'K4']],
            ['name' => 'EVOS Glory', 'seed' => 3, 'captain' => 'Oura', 'captain_id' => 'EV-9001003', 'members' => ['Oura (Captain)', 'E1', 'E2', 'E3', 'E4']],
            ['name' => 'Rimba Gaming', 'seed' => 4, 'captain' => 'Rama', 'captain_id' => 'RG-9001004', 'members' => ['Rama (Captain)', 'R1', 'R2', 'R3', 'R4']],
            ['name' => 'RRQ Hoshi', 'seed' => 5, 'captain' => 'Skylar', 'captain_id' => 'RR-9001005', 'members' => ['Skylar (Captain)', 'Q1', 'Q2', 'Q3', 'Q4']],
            ['name' => 'Lumina Squad', 'seed' => 6, 'captain' => 'Lumi', 'captain_id' => 'LS-9001006', 'members' => ['Lumi (Captain)', 'L1', 'L2', 'L3', 'L4']],
            ['name' => 'Garuda Nine', 'seed' => 7, 'captain' => 'Gana', 'captain_id' => 'GN-9001007', 'members' => ['Gana (Captain)', 'G1', 'G2', 'G3', 'G4']],
            ['name' => 'Bayu Esports', 'seed' => 8, 'captain' => 'Bayu', 'captain_id' => 'BE-9001008', 'members' => ['Bayu (Captain)', 'B1', 'B2', 'B3', 'B4']],
        ];

        $teams = [];
        foreach ($teamDefs as $def) {
            $team = Team::updateOrCreate(
                ['tournament_id' => $tournament->id, 'name' => $def['name']],
                [
                    'seed' => $def['seed'],
                    'captain_name' => $def['captain'],
                    'captain_game_id' => $def['captain_id'],
                    'members' => $def['members'],
                    'status' => 'active',
                ]
            );
            $team->forceFill(['created_at' => $at(10, 9, 22), 'updated_at' => $at(12, 19, 48)])->save();
            $teams[$def['name']] = $team;
        }

        foreach ($teamDefs as $index => $def) {
            $isBudi = $def['name'] === 'Nusantara Wolves';
            $registration = Registration::updateOrCreate(
                ['tournament_id' => $tournament->id, 'team_id' => $teams[$def['name']]->id],
                [
                    'user_id' => $isBudi ? $budi->id : null,
                    'team_name' => $def['name'],
                    'captain_name' => $def['captain'],
                    'game_id' => $def['captain_id'],
                    'whatsapp' => $isBudi ? '081234567899' : '08120000'.str_pad((string) (100 + $index), 4, '0', STR_PAD_LEFT),
                    'payment_type' => 'ewallet',
                    'account_detail' => $isBudi ? '0812****8899' : '0812****'.str_pad((string) (100 + $index), 4, '0', STR_PAD_LEFT),
                    'amount' => 150000,
                    'status' => 'paid',
                    'paid_at' => $isBudi ? $at(15, 12, 20) : $at(12, 19, 48),
                ]
            );
            $registration->forceFill([
                'created_at' => $at(12, 19, 48),
                'updated_at' => $isBudi ? $at(15, 12, 20) : $at(12, 19, 48),
            ])->save();

            if ($isBudi) {
                EscrowTransaction::updateOrCreate(
                    ['registration_id' => $registration->id, 'type' => 'registration'],
                    [
                        'tournament_id' => $tournament->id,
                        'user_id' => $budi->id,
                        'amount' => 150000,
                        'status' => 'held',
                        'description' => 'Biaya pendaftaran Nusantara Wolves - MLBB Legends 8 Team',
                        'reference' => 'ESC-MLBB8-BUDI-001',
                        'method' => 'ewallet',
                        'account_type' => 'ewallet',
                        'account_number' => '0812****8899',
                        'processed_at' => $at(15, 12, 20),
                    ]
                );
            }
        }

        TournamentMatch::where('tournament_id', $tournament->id)->delete();

        $m1 = TournamentMatch::create([
            'tournament_id' => $tournament->id, 'bracket' => 'upper', 'round' => 1, 'match_number' => 1,
            'team1_id' => $teams['Nusantara Wolves']->id, 'team2_id' => $teams['Kraken ID']->id,
            'team1_score' => 2, 'team2_score' => 0,
            'winner_id' => $teams['Nusantara Wolves']->id, 'loser_id' => $teams['Kraken ID']->id,
            'status' => 'finished', 'played_at' => $at(15, 14, 0),
        ]);
        $m2 = TournamentMatch::create([
            'tournament_id' => $tournament->id, 'bracket' => 'upper', 'round' => 1, 'match_number' => 2,
            'team1_id' => $teams['EVOS Glory']->id, 'team2_id' => $teams['Rimba Gaming']->id,
            'team1_score' => 2, 'team2_score' => 1,
            'winner_id' => $teams['EVOS Glory']->id, 'loser_id' => $teams['Rimba Gaming']->id,
            'status' => 'finished', 'played_at' => $at(15, 15, 30),
        ]);
        $m3 = TournamentMatch::create([
            'tournament_id' => $tournament->id, 'bracket' => 'upper', 'round' => 1, 'match_number' => 3,
            'team1_id' => $teams['RRQ Hoshi']->id, 'team2_id' => $teams['Lumina Squad']->id,
            'team1_score' => 2, 'team2_score' => 0,
            'winner_id' => $teams['RRQ Hoshi']->id, 'loser_id' => $teams['Lumina Squad']->id,
            'status' => 'finished', 'played_at' => $at(15, 14, 0),
        ]);
        $m4 = TournamentMatch::create([
            'tournament_id' => $tournament->id, 'bracket' => 'upper', 'round' => 1, 'match_number' => 4,
            'team1_id' => $teams['Garuda Nine']->id, 'team2_id' => $teams['Bayu Esports']->id,
            'team1_score' => 2, 'team2_score' => 1,
            'winner_id' => $teams['Garuda Nine']->id, 'loser_id' => $teams['Bayu Esports']->id,
            'status' => 'finished', 'played_at' => $at(15, 15, 30),
        ]);
        $m5 = TournamentMatch::create([
            'tournament_id' => $tournament->id, 'bracket' => 'upper', 'round' => 2, 'match_number' => 5,
            'team1_id' => $teams['Nusantara Wolves']->id, 'team2_id' => $teams['EVOS Glory']->id,
            'status' => 'scheduled', 'played_at' => $at(16, 15, 0),
            'room_id' => '7384 2915', 'room_password' => 'wolf26',
        ]);
        $m6 = TournamentMatch::create([
            'tournament_id' => $tournament->id, 'bracket' => 'upper', 'round' => 2, 'match_number' => 6,
            'team1_id' => $teams['RRQ Hoshi']->id, 'team2_id' => $teams['Garuda Nine']->id,
            'status' => 'scheduled', 'played_at' => $at(16, 16, 30),
        ]);
        $m7 = TournamentMatch::create([
            'tournament_id' => $tournament->id, 'bracket' => 'upper', 'round' => 3, 'match_number' => 7,
            'status' => 'pending', 'played_at' => $at(18, 19, 0),
        ]);

        foreach ([[$m1, $m5, 1], [$m2, $m5, 2], [$m3, $m6, 1], [$m4, $m6, 2], [$m5, $m7, 1], [$m6, $m7, 2]] as [$from, $to, $slot]) {
            $from->update(['next_winner_match_id' => $to->id, 'next_winner_slot' => $slot]);
        }

        $notifs = [
            ['title' => 'Room ID dibagikan penyelenggara', 'message' => 'Semifinal vs EVOS Glory · Room 7384 2915, password wolf26. Masuk 10 menit sebelum mulai.', 'at' => $at(16, 13, 18), 'read' => false],
            ['title' => 'Lawan semifinal ditetapkan', 'message' => 'Nusantara Wolves akan menghadapi EVOS Glory di Round 2 (Semifinal).', 'at' => $at(16, 12, 58), 'read' => false],
            ['title' => 'Round 2 (Semifinal) dimulai', 'message' => 'Jadwal pertandingan kamu pukul 15.00 WIB. Siapkan timmu.', 'at' => $at(16, 11, 0), 'read' => false],
            ['title' => 'Pembayaran terverifikasi', 'message' => 'Pembayaran pendaftaran Rp 150.000 untuk MLBB Legends 8 Team sudah diterima (Escrow).', 'at' => $at(15, 12, 20), 'read' => true],
        ];
        foreach ($notifs as $n) {
            $notification = AppNotification::updateOrCreate(
                ['user_id' => $budi->id, 'title' => $n['title']],
                [
                    'message' => $n['message'],
                    'read_at' => $n['read'] ? $n['at']->copy()->addMinutes(5) : null,
                    'audience' => 'peserta',
                    'recipient_email' => $budi->email,
                    'tournament_id' => $tournament->id,
                ]
            );
            $notification->forceFill([
                'created_at' => $n['at'],
                'updated_at' => $n['at'],
            ])->save();
        }

        AppNotification::where('user_id', $budi->id)
            ->whereNotIn('title', array_column($notifs, 'title'))
            ->delete();

        ActivityLog::where('user_id', $budi->id)->delete();
        $logs = [
            ['Membuka Room ID Semifinal', 'Room 7384 2915 · password wolf26 · lawan EVOS Glory', 'key', $at(16, 13, 18)],
            ['Login ke platform', 'Masuk menggunakan akun peserta ArenaHub', 'user', $at(16, 12, 58)],
            ['Menyelesaikan Round 1', 'Menang 2–0 vs Kraken ID · MLBB Legends 8 Team', 'trophy', $at(15, 14, 52)],
            ['Pembayaran pendaftaran', 'Rp 150.000 · Status: Sudah Bayar (Escrow)', 'wallet', $at(15, 12, 20)],
            ['Mendaftar turnamen', 'MLBB Legends 8 Team · Nusantara Wolves', 'check', $at(12, 19, 48)],
            ['Membuat tim', 'Nusantara Wolves · Mobile Legends', 'team', $at(10, 9, 22)],
        ];
        foreach ($logs as [$action, $description, $icon, $occurred]) {
            ActivityLog::create([
                'user_id' => $budi->id,
                'action' => $action,
                'description' => $description,
                'icon' => $icon,
                'meta' => ['source' => 'seeder'],
                'occurred_at' => $occurred,
                'created_at' => $occurred,
                'updated_at' => $occurred,
            ]);
        }
    }
}
