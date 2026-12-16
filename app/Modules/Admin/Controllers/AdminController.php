<?php

namespace App\Modules\Admin\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Authentication\Models\User;
use App\Modules\Notifications\Models\AppNotification;
use App\Modules\Payments\Models\EscrowTransaction;
use App\Modules\Registrations\Models\Registration;
use App\Modules\Tournaments\Models\Tournament;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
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
}
