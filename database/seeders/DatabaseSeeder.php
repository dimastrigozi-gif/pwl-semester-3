<?php

namespace Database\Seeders;

use App\Models\EscrowTransaction;
use App\Models\Registration;
use App\Models\Team;
use App\Models\User;
use App\Support\TournamentPackage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Hash;
use App\Models\Tournament;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@arenahub.id'],
            [
                'name' => 'Super Admin',
                'username' => 'admin',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
                'roles' => ['super_admin'],
            ]
        );

        $organizer = User::updateOrCreate(
            ['email' => 'organizer@arenahub.id'],
            [
                'name' => 'Organizer Demo',
                'username' => 'organizer',
                'password' => Hash::make('password'),
                'role' => 'organizer',
                'roles' => ['organizer', 'peserta'],
            ]
        );

        $peserta = User::updateOrCreate(
            ['email' => 'budi.santoso@email.com'],
            [
                'name' => 'Budi Santoso',
                'username' => 'budisantoso',
                'password' => Hash::make('password'),
                'role' => 'peserta',
                'roles' => ['peserta', 'organizer'],
                'phone' => '081234567899',
                'game_id' => '21948 3317 (2204)',
                'nickname' => 'WolfBudi',
                'position' => 'Jungler',
            ]
        );

        $demoPeserta = User::updateOrCreate(
            ['email' => 'peserta@arenahub.id'],
            [
                'name' => 'Peserta Demo',
                'username' => 'pesertademo',
                'password' => Hash::make('password'),
                'role' => 'peserta',
                'roles' => ['peserta'],
            ]
        );

        // Additional demo users per task requirements
        $user1 = User::updateOrCreate(
            ['email' => 'user@arenahub.id'],
            [
                'name' => 'User Satu',
                'username' => 'user1',
                'password' => Hash::make('password'),
                'role' => 'peserta',
                'roles' => ['peserta', 'organizer'],
            ]
        );

        $user2 = User::updateOrCreate(
            ['email' => 'user2@arenahub.id'],
            [
                'name' => 'User Dua',
                'username' => 'user2',
                'password' => Hash::make('password'),
                'role' => 'peserta',
                'roles' => ['peserta', 'organizer'],
            ]
        );

        $now = Carbon::now()->startOfDay();

        $tournaments = [
            [
                'title' => 'MLBB Campus Championship',
                'description' => 'Turnamen Mobile Legends antar kampus dengan format upper/lower bracket dan escrow penuh.',
                'game' => 'mlbb',
                'game_mode' => '5 vs 5',
                'bracket_format' => 'double_elimination',
                'package' => 'reguler',
                'quota' => 8,
                'price' => 50000,
                'platform_fee' => 50000,
                'pool_prize' => 300000,
                'start_date' => $now->copy()->addDays(2),
                'status' => 'mencari_peserta',
                'verified_by' => 'Super Admin',
                'verified_at' => $now,
            ],
            [
                'title' => 'Valorant Night Series',
                'description' => 'Malam penuh taktik Valorant 5v5 untuk komunitas dan kampus.',
                'game' => 'valorant',
                'game_mode' => '5 vs 5',
                'bracket_format' => 'double_elimination',
                'package' => 'promosi',
                'quota' => 8,
                'price' => 75000,
                'platform_fee' => 500000,
                'pool_prize' => 600000,
                'start_date' => $now->copy()->addDays(3),
                'status' => 'mencari_peserta',
                'verified_by' => 'Super Admin',
                'verified_at' => $now,
            ],
            [
                'title' => 'eFootball Pro League',
                'description' => 'Liga eFootball online dengan pertandingan 1v1 dan 2v2.',
                'game' => 'efootball',
                'game_mode' => '1 vs 1',
                'bracket_format' => 'double_elimination',
                'package' => 'promosi',
                'quota' => 8,
                'price' => 0,
                'platform_fee' => 500000,
                'pool_prize' => 600000,
                'start_date' => $now->copy()->addDays(4),
                'status' => 'berjalan',
                'verified_by' => 'Super Admin',
                'verified_at' => $now,
            ],
            [
                'title' => 'MLBB Sultan Cup',
                'description' => 'Turnamen 16 tim dengan hadiah besar dan verifikasi admin.',
                'game' => 'mlbb',
                'game_mode' => '5 vs 5',
                'bracket_format' => 'double_elimination',
                'package' => 'reguler',
                'quota' => 16,
                'price' => 100000,
                'platform_fee' => 50000,
                'pool_prize' => 1500000,
                'start_date' => $now->copy()->addDays(5),
                'status' => 'menunggu_verifikasi',
            ],
            [
                'title' => 'Valorant Ace Invitational',
                'description' => 'Turnamen undangan untuk tim Valorant terbaik.',
                'game' => 'valorant',
                'game_mode' => '5 vs 5',
                'bracket_format' => 'double_elimination',
                'package' => 'premium',
                'quota' => 8,
                'price' => 50000,
                'platform_fee' => 2000000,
                'pool_prize' => 1200000,
                'start_date' => $now->copy()->subDays(2),
                'status' => 'selesai',
                'verified_by' => 'Super Admin',
                'verified_at' => $now->copy()->subDays(5),
            ],
            [
                'title' => 'eFootball Champions Cup',
                'description' => 'Kompetisi eFootball 16 tim dengan bracket penuh.',
                'game' => 'efootball',
                'game_mode' => '2 vs 2',
                'bracket_format' => 'double_elimination',
                'package' => 'premium',
                'quota' => 16,
                'price' => 25000,
                'platform_fee' => 2000000,
                'pool_prize' => 2000000,
                'start_date' => $now->copy()->addDays(6),
                'status' => 'mencari_peserta',
                'verified_by' => 'Super Admin',
                'verified_at' => $now,
            ],
        ];

        $teamNames = [
            'Garuda Esport',
            'Nexus Five',
            'Radiant Squad',
            'Sultan Wolves',
            'Viper Army',
            'Phoenix Rise',
            'Titan Gaming',
            'Aurora X',
            'Falcon Nine',
            'Nova United',
            'Dragon Force',
            'Iron Wolves',
            'Sky Legion',
            'Crimson Vipers',
            'Neon Wolves',
            'Solar Flare',
        ];

        foreach ($tournaments as &$data) {
            $breakdown = TournamentPackage::breakdown($data['package'], (int) $data['quota']);
            $data['price'] = $breakdown['biaya_pendaftaran'];
            $data['platform_fee'] = $breakdown['biaya_paket'];
            $data['pool_prize'] = $breakdown['pool_prize'];
            $data['commission'] = $breakdown['komisi'];
            $prizes = $breakdown['prizes'];
            $data['prize_1'] = $prizes[0]['amount'];
            $data['prize_2'] = $prizes[1]['amount'];
            $data['prize_mvp'] = $prizes[2]['amount'];
        }
        unset($data);

        foreach ($tournaments as $data) {
            $tournament = Tournament::updateOrCreate(
                ['title' => $data['title']],
                $data
            );

            $paidCount = match ($tournament->title) {
                'MLBB Campus Championship' => 8,
                'Valorant Night Series' => 7,
                'eFootball Pro League' => 8,
                default => 0,
            };

            for ($i = 0; $i < $paidCount; $i++) {
                $team = Team::firstOrCreate([
                    'tournament_id' => $tournament->id,
                    'name' => $teamNames[$i],
                ], [
                    'captain_name' => 'Captain '.$teamNames[$i],
                    'captain_game_id' => 'ID-'.strtoupper(substr(md5($teamNames[$i]), 0, 6)),
                    'status' => 'active',
                    'seed' => $i + 1,
                ]);

                $registration = Registration::firstOrCreate([
                    'tournament_id' => $tournament->id,
                    'team_name' => $team->name,
                ], [
                    'user_id' => $demoPeserta->id,
                    'team_id' => $team->id,
                    'captain_name' => 'Captain '.$team->name,
                    'game_id' => 'ID-'.strtoupper(substr(md5($team->name), 0, 6)),
                    'whatsapp' => '08120000'.str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT),
                    'amount' => $tournament->price,
                    'status' => 'paid',
                    'paid_at' => $now,
                ]);

                EscrowTransaction::firstOrCreate([
                    'registration_id' => $registration->id,
                    'type' => 'registration',
                ], [
                    'tournament_id' => $tournament->id,
                    'user_id' => $demoPeserta->id,
                    'amount' => $tournament->price,
                    'status' => 'held',
                    'description' => 'Biaya pendaftaran '.$team->name.' untuk '.$tournament->title,
                    'processed_at' => $now,
                ]);
            }

            EscrowTransaction::firstOrCreate([
                'tournament_id' => $tournament->id,
                'type' => 'platform_fee',
            ], [
                'amount' => $tournament->platform_fee,
                'status' => 'paid',
                'description' => 'Biaya platform '.$tournament->title,
                'created_by' => 'Super Admin',
                'processed_at' => $now,
            ]);
        }

        // contoh antrean pencairan hadiah
        $prizeRows = [
            ['Valorant Ace Invitational', 'released', 'Juara: Nexus Five'],
            ['eFootball Pro League', 'processing', 'Juara: Radiant FC'],
            ['MLBB Campus Championship', 'pending', 'Juara: Garuda Esport'],
            ['Valorant Night Series', 'pending', 'Juara: Viper Army'],
        ];

        foreach ($prizeRows as [$title, $status, $winner]) {
            $tournament = Tournament::where('title', $title)->first();

            if (! $tournament) {
                continue;
            }

            EscrowTransaction::firstOrCreate([
                'tournament_id' => $tournament->id,
                'type' => 'prize',
            ], [
                'amount' => $tournament->pool_prize,
                'status' => $status,
                'description' => $winner,
                'created_by' => 'Super Admin',
                'processed_at' => $status === 'released' ? $now->copy()->subDay() : null,
            ]);
        }

        $this->call(PesertaDashboardSeeder::class);
    }
}
