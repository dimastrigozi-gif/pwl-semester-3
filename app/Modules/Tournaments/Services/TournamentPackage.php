<?php

namespace App\Modules\Tournaments\Services;

class TournamentPackage
{
    public const CONFIG = [
        'premium' => [
            16 => [
                'package' => 'Premium',
                'teams' => 16,
                'biaya_paket' => 2000000,
                'biaya_pendaftaran' => 500000,
                'komisi' => 3000000,
                'pool_prize' => 5000000,
            ],
            8 => [
                'package' => 'Premium',
                'teams' => 8,
                'biaya_paket' => 2000000,
                'biaya_pendaftaran' => 750000,
                'komisi' => 3000000,
                'pool_prize' => 3000000,
            ],
        ],
        'promosi' => [
            16 => [
                'package' => 'Promosi',
                'teams' => 16,
                'biaya_paket' => 500000,
                'biaya_pendaftaran' => 150000,
                'komisi' => 900000,
                'pool_prize' => 1500000,
            ],
            8 => [
                'package' => 'Promosi',
                'teams' => 8,
                'biaya_paket' => 500000,
                'biaya_pendaftaran' => 250000,
                'komisi' => 900000,
                'pool_prize' => 1100000,
            ],
        ],
        'reguler' => [
            16 => [
                'package' => 'Reguler',
                'teams' => 16,
                'biaya_paket' => 50000,
                'biaya_pendaftaran' => 30000,
                'komisi' => 150000,
                'pool_prize' => 330000,
            ],
            8 => [
                'package' => 'Reguler',
                'teams' => 8,
                'biaya_paket' => 50000,
                'biaya_pendaftaran' => 50000,
                'komisi' => 150000,
                'pool_prize' => 250000,
            ],
        ],
    ];

    public static function breakdown(string $package, int $teams): array
    {
        $key = strtolower(trim($package));
        $teams = in_array($teams, [8, 16], true) ? $teams : 16;
        $base = self::CONFIG[$key][$teams] ?? self::CONFIG['reguler'][$teams];

        $pool = $base['pool_prize'];

        return array_merge($base, [
            'package_key' => $key,
            'prizes' => self::prizeRows($pool),
        ]);
    }

    public static function frontendConfig(): array
    {
        $config = [];

        foreach (self::CONFIG as $key => $variants) {
            $label = strtoupper($key);
            foreach ($variants as $teams => $breakdown) {
                $config[$label][$teams] = [
                    'tiket' => $breakdown['biaya_pendaftaran'],
                    'pool' => $breakdown['pool_prize'],
                    'j1' => self::prizeRows($breakdown['pool_prize'])[0]['amount'],
                    'j2' => self::prizeRows($breakdown['pool_prize'])[1]['amount'],
                    'mvp' => self::prizeRows($breakdown['pool_prize'])[2]['amount'],
                ];
            }
        }

        return $config;
    }

    public static function prizeRows(int $pool): array
    {
        $rows = [
            ['key' => 'juara_1', 'label' => 'Juara 1', 'percent' => 60],
            ['key' => 'juara_2', 'label' => 'Juara 2', 'percent' => 30],
            ['key' => 'mvp', 'label' => 'MVP', 'percent' => 10],
        ];

        $allocated = 0;
        $count = count($rows);
        foreach ($rows as $index => &$row) {
            $amount = $index === $count - 1
                ? $pool - $allocated
                : (int) round($pool * $row['percent'] / 100);
            $allocated += $amount;
            $row['nominal'] = $amount;
            $row['amount'] = $amount;
        }

        return $rows;
    }
}
