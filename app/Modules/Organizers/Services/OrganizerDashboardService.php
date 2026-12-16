<?php

namespace App\Modules\Organizers\Services;

use App\Modules\Games\Services\GameCatalog;
use App\Modules\Payments\Models\EscrowTransaction;
use App\Modules\Registrations\Models\Registration;
use App\Modules\Tournaments\Models\Tournament;

/**
 * Menyiapkan data dashboard dan daftar turnamen milik penyelenggara.
 */
class OrganizerDashboardService
{
    /**
     * Mengambil daftar turnamen yang dikelola beserta jumlah peserta terbayar.
     */
    public function tournaments(): array
    {
        return Tournament::query()
            ->withCount(['registrations as paid_registrations_count' => fn ($q) => $q->where('status', 'paid')])
            ->latest()
            ->get()
            ->map(function (Tournament $tournament) {
                return [
                    'id' => $tournament->id,
                    'title' => $tournament->title,
                    'game' => GameCatalog::label($tournament->game),
                    'date' => $tournament->start_date ? $tournament->start_date->format('d M Y') : '-',
                    'status' => $tournament->status,
                    'participants' => $tournament->paid_registrations_count,
                    'quota' => $tournament->quota,
                    'package' => $tournament->package,
                    'pool_prize' => $tournament->pool_prize,
                ];
            })
            ->all();
    }

    /**
     * Menyusun data lengkap halaman dashboard penyelenggara.
     */
    public function dashboardData(): array
    {
        $turnamen = $this->tournaments();

        return [
            'turnamen' => $turnamen,
            'paket' => ['nama' => 'Pay per Tournament', 'aktif_sampai' => 'Tanpa langganan', 'koin' => 0],
            'stats' => [
                'total' => count($turnamen),
                'peserta' => array_sum(array_column($turnamen, 'participants')),
                'pendaftaran' => Registration::where('status', 'pending')->count(),
                'aktif' => count(array_filter($turnamen, fn ($item) => $item['status'] === 'berjalan')),
                'komisi' => (int) EscrowTransaction::where('type', 'platform_fee')->where('status', 'paid')->sum('amount'),
            ],
        ];
    }
}
