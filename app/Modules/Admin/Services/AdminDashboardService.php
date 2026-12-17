<?php

namespace App\Modules\Admin\Services;

use App\Modules\Authentication\Models\User;
use App\Modules\Payments\Models\EscrowTransaction;
use App\Modules\Tournaments\Models\Tournament;


class AdminDashboardService
{
   //...// 
    public function dashboardData(): array
    {
        $turnamen = Tournament::query()
            ->withCount(['registrations as paid_registrations_count' => fn ($q) => $q->where('status', 'paid')])
            ->latest()
            ->get()
            ->map(function ($tournament) {
                $status = $tournament->status;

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
                ][$tournament->game] ?? strtoupper($tournament->game);

                return [
                    'id' => $tournament->id,
                    'title' => $tournament->title,
                    'game' => $game,
                    'status' => $status,
                    'status_label' => $label,
                    'quota' => $tournament->quota,
                    'participants' => $tournament->paid_registrations_count,
                    'package' => $tournament->package ?? 'reguler',
                    'platform_fee' => $tournament->platform_fee ?? 50000,
                    'pool_prize' => (int) ($tournament->pool_prize ?? 0),
                    'start_date' => $tournament->start_date ? $tournament->start_date->format('d M Y') : '-',
                    'created_at' => $tournament->created_at ? $tournament->created_at->format('d M Y H:i') : '-',
                    'created_at_raw' => $tournament->created_at ? $tournament->created_at->toDateString() : null,
                    'verified_by' => $tournament->verified_by,
                    'verified_at' => $tournament->verified_at ? $tournament->verified_at->format('d M Y H:i') : null,
                ];
            })->all();

        $pencairan = EscrowTransaction::where('type', 'prize')
            ->latest()
            ->limit(10)
            ->get()
            ->map(function (EscrowTransaction $transaction) {
                $status = match ($transaction->status) {
                    'processing' => 'Diproses',
                    'released' => 'Dibayar',
                    default => 'Menunggu Review',
                };

                return [
                    'id' => $transaction->id,
                    'turnamen' => $transaction->tournament?->title ?? 'Turnamen',
                    'pemenang' => $transaction->description ?? 'Juara Turnamen',
                    'jumlah' => $transaction->amount,
                    'status' => $status,
                    'status_raw' => $transaction->status,
                    'tanggal' => $transaction->created_at->format('d M Y'),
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

        $aktivitas = EscrowTransaction::latest()->limit(5)->get()->map(function (EscrowTransaction $transaction) {
            $isIncome = $transaction->type !== 'prize';

            return [
                'teks' => $transaction->description ?: ucfirst($transaction->type),
                'nominal' => $isIncome ? $transaction->amount : -$transaction->amount,
                'waktu' => $transaction->created_at->diffForHumans(),
                'tipe' => $isIncome ? 'masuk' : 'keluar',
            ];
        })->all();

        // jumlah turnamen per status (untuk diagram donut)
        $statusCounts = array_merge(
            ['menunggu_verifikasi' => 0, 'mencari_peserta' => 0, 'berjalan' => 0, 'selesai' => 0],
            collect($turnamen)->countBy('status')->all()
        );

        // jumlah turnamen yang dibuat per hari selama 7 hari terakhir (untuk grafik garis)
        $namaHari = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        $dibuatPerHari = Tournament::query()
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->get()
            ->countBy(fn ($tournament) => $tournament->created_at->toDateString());

        $grafik = [];
        for ($i = 6; $i >= 0; $i--) {
            $hari = now()->subDays($i);
            $grafik[] = [
                'label' => $namaHari[$hari->dayOfWeek],
                'tanggal' => $hari->toDateString(),
                'jumlah' => (int) ($dibuatPerHari[$hari->toDateString()] ?? 0),
            ];
        }

        return [
            'saldo_escrow' => $saldoEscrow,
            'antrean_pencairan' => $antrean,
            'pencairan_bulan_ini' => $pencairanBulanIni,
            'komisi_platform' => $komisi,
            'turnamen_aktif' => Tournament::where('status', 'berjalan')->count(),
            'total_turnamen' => count($turnamen),
            'status_counts' => $statusCounts,
            'grafik' => $grafik,
            'total_pengguna' => User::count(),
            'pencairan' => $pencairan,
            'aktivitas' => $aktivitas,
            'turnamen' => $turnamen,
        ];
    }
}