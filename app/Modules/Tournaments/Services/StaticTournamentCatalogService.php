<?php

namespace App\Modules\Tournaments\Services;

/**
 * Katalog turnamen statis (demo/promosi/premium).
 * Dipisahkan dari file route agar route hanya berisi definisi endpoint,
 * sedangkan data presentasi tetap mudah ditemukan di domain turnamen.
 */
class StaticTournamentCatalogService
{
    /**
     * Mengambil data turnamen premium berdasarkan slug.
     */
    public function findPremium(string $slug): ?array
    {
        return $this->premiumTournaments()[$slug] ?? null;
    }

    /**
     * Mengambil data turnamen demo/promosi berdasarkan slug.
     */
    public function findSpotlight(string $slug): ?array
    {
        return $this->spotlightTournaments()[$slug] ?? null;
    }

    /**
     * Daftar turnamen premium berbasis slug (data statis frontend, tanpa database).
     */
    public function premiumTournaments(): array
    {
        return [
            'mlbb-16-team' => [
                'id' => 7,
                'title' => 'MLBB Legends Cup â€” Premium 16 Team',
                'game_id' => 'mlbb',
                'package' => 'premium',
                'mode' => 'Online',
                'date_label' => 'Sabtu, 20 Desember 2026',
                'time' => '19:00',
                'participants' => 15,
                'quota' => 16,
                'price' => 500000,
                'prize_pool' => 5000000,
                'prize_1' => 3000000,
                'prize_2' => 1500000,
                'prize_mvp' => 500000,
                'status' => 'upcoming',
                'banner_image' => asset('images/posters/poster1.jpg'),
                'description' => 'MLBB Legends Cup premium untuk 16 tim terbaik. Pertandingan online dengan bracket double elimination, upper dan lower bracket, serta hadiah dikunci di escrow ArenaHub.',
                'organizer_name' => 'ArenaHub',
            ],
            'mlbb-8-team' => [
                'id' => 8,
                'title' => 'MLBB Legends Cup â€” Premium 8 Team',
                'game_id' => 'mlbb',
                'package' => 'premium',
                'mode' => 'Online',
                'date_label' => 'Minggu, 21 Desember 2026',
                'time' => '20:00',
                'participants' => 8,
                'quota' => 8,
                'price' => 750000,
                'prize_pool' => 3000000,
                'prize_1' => 1800000,
                'prize_2' => 900000,
                'prize_mvp' => 300000,
                'status' => 'berjalan',
                'current_round' => 'Round 2 (Semifinal)',
                'participants_list' => [
                    ['team_name' => 'EVOS Glory', 'captain_name' => 'Oura', 'seed' => 1],
                    ['team_name' => 'RRQ Hoshi', 'captain_name' => 'Albert', 'seed' => 2],
                    ['team_name' => 'ONIC Esports', 'captain_name' => 'Butsss', 'seed' => 3],
                    ['team_name' => 'Bigetron Alpha', 'captain_name' => 'Kairi', 'seed' => 4],
                    ['team_name' => 'Alter Ego', 'captain_name' => 'Celiboy', 'seed' => 5],
                    ['team_name' => 'Geek Fam', 'captain_name' => 'Baloy', 'seed' => 6],
                    ['team_name' => 'Aura Fire', 'captain_name' => 'High', 'seed' => 7],
                    ['team_name' => 'Fnatic ONIC', 'captain_name' => 'Kiboy', 'seed' => 8],
                ],
                'banner_image' => asset('images/posters/poster2.jpg'),
                'description' => 'MLBB Legends Cup premium untuk 8 tim pilihan. Format online double elimination dengan hadiah yang dikunci aman di escrow ArenaHub sampai juara ditetapkan.',
                'organizer_name' => 'ArenaHub',
            ],
            'ukm-rpb-cup-efootball' => [
                'id' => 3,
                'title' => 'TURNAMEN UKM RPB CUP EFOOTBALL',
                'game_id' => 'efootball',
                'package' => 'promosi',
                'mode' => 'Online',
                'date_label' => 'Sabtu, 27 Desember 2026',
                'time' => '19:00',
                'participants' => 15,
                'quota' => 16,
                'price' => 150000,
                'prize_pool' => 1500000,
                'prize_1' => 900000,
                'prize_2' => 450000,
                'prize_mvp' => 150000,
                'status' => 'upcoming',
                'banner_image' => asset('images/posters/poster3.jpg'),
                'description' => 'Turnamen UKM RPB Cup eFootball untuk 16 tim. Pertandingan online dengan bracket double elimination dan hadiah dikunci di escrow ArenaHub.',
                'organizer_name' => 'ArenaHub',
            ],
            'mlbb-poliwangi-cup' => [
                'id' => 1,
                'title' => 'TURNAMEN MLBB POLIWANGI CUP',
                'game_id' => 'mlbb',
                'package' => 'promosi',
                'mode' => 'Online',
                'date_label' => 'Minggu, 28 Desember 2026',
                'time' => '20:00',
                'participants' => 4,
                'quota' => 8,
                'price' => 250000,
                'prize_pool' => 1100000,
                'prize_1' => 660000,
                'prize_2' => 330000,
                'prize_mvp' => 110000,
                'status' => 'upcoming',
                'banner_image' => asset('images/posters/poster1.jpg'),
                'description' => 'Turnamen MLBB Poliwangi Cup untuk 8 tim. Format online double elimination dengan hadiah yang dikunci aman di escrow ArenaHub sampai juara ditetapkan.',
                'organizer_name' => 'ArenaHub',
            ],
            'reguler-16-team' => [
                'id' => 1,
                'title' => 'Turnamen Reguler 16 Tim',
                'game_id' => 'mlbb',
                'package' => 'reguler',
                'mode' => 'Online',
                'date_label' => 'Sabtu, 3 Januari 2027',
                'time' => '19:00',
                'participants' => 16,
                'quota' => 16,
                'price' => 30000,
                'prize_pool' => 330000,
                'prize_1' => 198000,
                'prize_2' => 99000,
                'prize_mvp' => 33000,
                'status' => 'berjalan',
                'current_round' => 'Round 2 (Semifinal)',
                'participants_list' => [
                    ['team_name' => 'EVOS Glory', 'captain_name' => 'Oura', 'seed' => 1],
                    ['team_name' => 'RRQ Hoshi', 'captain_name' => 'Albert', 'seed' => 2],
                    ['team_name' => 'ONIC Esports', 'captain_name' => 'Butsss', 'seed' => 3],
                    ['team_name' => 'Bigetron Alpha', 'captain_name' => 'Kairi', 'seed' => 4],
                    ['team_name' => 'Alter Ego', 'captain_name' => 'Celiboy', 'seed' => 5],
                    ['team_name' => 'Geek Fam', 'captain_name' => 'Baloy', 'seed' => 6],
                    ['team_name' => 'Aura Fire', 'captain_name' => 'High', 'seed' => 7],
                    ['team_name' => 'Rebellion Zion', 'captain_name' => 'Widy', 'seed' => 8],
                    ['team_name' => 'Dewa United', 'captain_name' => 'Bottle', 'seed' => 9],
                    ['team_name' => 'Team Liquid ID', 'captain_name' => 'Jayden', 'seed' => 10],
                    ['team_name' => 'Fnatic ONIC', 'captain_name' => 'Kiboy', 'seed' => 11],
                    ['team_name' => 'Sanz Esports', 'captain_name' => 'Vyn', 'seed' => 12],
                    ['team_name' => 'Red Bull Rebellion', 'captain_name' => 'Rippo', 'seed' => 13],
                    ['team_name' => 'TNC Pro Team', 'captain_name' => 'Tzy', 'seed' => 14],
                    ['team_name' => 'Aura Esports', 'captain_name' => 'Ferxiic', 'seed' => 15],
                    ['team_name' => 'BOOM Esports', 'captain_name' => 'Bla', 'seed' => 16],
                ],
                'banner_image' => asset('images/posters/poster1.jpg'),
                'description' => 'Turnamen reguler untuk 16 tim. Pertandingan online dengan bracket double elimination dan hadiah dikunci di escrow ArenaHub.',
                'organizer_name' => 'ArenaHub',
            ],
            'reguler-8-team' => [
                'id' => 3,
                'title' => 'Turnamen Reguler 8 Tim',
                'game_id' => 'mlbb',
                'package' => 'reguler',
                'mode' => 'Online',
                'date_label' => 'Minggu, 4 Januari 2027',
                'time' => '20:00',
                'participants' => 8,
                'quota' => 8,
                'price' => 50000,
                'prize_pool' => 250000,
                'prize_1' => 150000,
                'prize_2' => 75000,
                'prize_mvp' => 25000,
                'status' => 'selesai',
                'winner_1' => 'EVOS Glory',
                'winner_2' => 'RRQ Hoshi',
                'mvp' => 'Oura',
                'participants_list' => [
                    ['team_name' => 'EVOS Glory', 'captain_name' => 'Oura', 'seed' => 1],
                    ['team_name' => 'RRQ Hoshi', 'captain_name' => 'Albert', 'seed' => 2],
                    ['team_name' => 'ONIC Esports', 'captain_name' => 'Butsss', 'seed' => 3],
                    ['team_name' => 'Bigetron Alpha', 'captain_name' => 'Kairi', 'seed' => 4],
                    ['team_name' => 'Alter Ego', 'captain_name' => 'Celiboy', 'seed' => 5],
                    ['team_name' => 'Sanz Esports', 'captain_name' => 'Vyn', 'seed' => 6],
                    ['team_name' => 'Red Bull Rebellion', 'captain_name' => 'Rippo', 'seed' => 7],
                    ['team_name' => 'TNC Pro Team', 'captain_name' => 'Tzy', 'seed' => 8],
                ],
                'banner_image' => asset('images/posters/poster2.jpg'),
                'description' => 'Turnamen reguler untuk 8 tim. Format online double elimination dengan hadiah yang dikunci aman di escrow ArenaHub sampai juara ditetapkan.',
                'organizer_name' => 'ArenaHub',
            ],
        ];
    }

    /**
     * Placeholder detail turnamen demo & promosi.
     */
    public function spotlightTournaments(): array
    {
        return [
            'demo' => [
                'slug' => 'demo',
                'title' => 'Demo Turnamen Mobile Legends',
                'status' => 'live',
                'status_label' => 'Live / Sedang Berjalan',
                'category' => 'Mobile Legends Â· Online',
                'pool' => 'Rp 0',
                'poster' => 'https://media.base44.com/images/public/6b0c252fc58711ea8e86ffef/985d8a2be27447c574983a15571bdb32_generated_image.png',
                'fallback' => 'images/posters/poster1.jpg',
            ],
            'promosi' => [
                'slug' => 'promosi',
                'title' => 'Turnamen Promosi Spesial',
                'status' => 'promosi',
                'status_label' => 'Promosi',
                'category' => 'Valorant Â· Online',
                'pool' => 'Rp 500.000',
                'poster' => 'https://media.base44.com/images/public/6b0c252fc58711ea8e86ffef/6d7b182014adce83e60bccefa2c868ae_generated_image.png',
                'fallback' => 'images/posters/poster2.jpg',
            ],
        ];
    }
}
