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
        $turnamen = Tournament::query()//didalam turnamen ini akan menyimpan hasil query dari model turnamen      
            ->withCount(['registrations as paid_registrations_count' => fn ($q) => $q->where('status', 'paid')])
            //(registrations) rl5 y9 (4)mlk1 Md1 Tournament 
                        // (as paid_registrations_count') 
                        // Memberikan nama hasil hitungannya menjadi paid_registrations_count.
                        // fn ($q) => $q->where('status', 'paid') hanya hitung pendaftaran yang memiliki status paid
            //withCount() meminta Laravel menghitung jumlah data dari relasi tersebut.
            ->latest() //urut data terbaru 
            ->get() // digunakan untuk mengolah setiap data dalam Collection.
            ->map(function ($tournament) { //5 turnamen diproses satu satu 
                $status = $tournament->status; //mengambil nilai kolom status dari satu turnamen.

                if ($status === 'pending') {
                    $status = 'menunggu_verifikasi';
                } elseif ($status === 'upcoming') {
                    $status = 'mencari_peserta';
                }

                if (! in_array($status, ['menunggu_verifikasi', 'mencari_peserta', 'berjalan', 'selesai'], true)) {
                    $status = 'mencari_peserta'; // "Jika status tidak ditemukan di dalam daftar status yang diperbolehkan, gunakan status default."
                }

                $label = [ // Ini adalah array asosiatif. Array asosiatif mempunyai pasangan key dan value.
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

                return [ // Ini membentuk data baru yang sudah disiapkan untuk kebutuhan Dashboard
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
              // didalam variabel pencarian ini akan menyimpan hasil query dari model escrow transaction 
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
            //untuk data aktivitas 

            return [
                'teks' => $transaction->description ?: ucfirst($transaction->type),
                'nominal' => $isIncome ? $transaction->amount : -$transaction->amount,
                'waktu' => $transaction->created_at->diffForHumans(), //Mengambil waktu pembuatan transaksi dan mengubahnya menjadi tulisan yang mudah dibaca manusia 
                'tipe' => $isIncome ? 'masuk' : 'keluar',
            ];
        })->all();

        // jumlah turnamen per status 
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
            'total_pengguna' => User::count(), // model user ini digunakan untuk menghitung jumlah data 
            'pencairan' => $pencairan,
            'aktivitas' => $aktivitas,
            'turnamen' => $turnamen,
        ];
    }
}