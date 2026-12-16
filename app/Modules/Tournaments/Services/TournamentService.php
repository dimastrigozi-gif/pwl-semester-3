<?php

namespace App\Modules\Tournaments\Services;

use App\Modules\Authentication\Models\User;
use App\Modules\Payments\Models\EscrowTransaction;
use App\Modules\Tournaments\Models\Tournament;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Logika bisnis turnamen: pembuatan oleh penyelenggara dan perubahan status mulai.
 * Menghitung paket, hadiah, dan biaya platform berdasarkan kuota turnamen.
 */
class TournamentService
{
    /**
     * Membuat turnamen baru dari data penyelenggara.
     * Bila $withPlatformEscrow true, sekaligus membuat transaksi escrow biaya platform.
     */
    public function createFromOrganizer(
        array $data,
        ?User $organizer,
        ?UploadedFile $banner = null,
        bool $withPlatformEscrow = false,
    ): Tournament {
        $paket = $data['paket'] ?? 'reguler';
        $quota = (int) $data['quota'];
        $breakdown = TournamentPackage::breakdown($paket, $quota);
        $pool = (int) $breakdown['pool_prize'];
        $prizes = TournamentPackage::prizeRows($pool);

        $bannerPath = $banner ? $banner->store('custom-banners', 'public') : null;

        $tournament = Tournament::create(array_merge([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'custom_banner_description' => $data['custom_banner_description'] ?? null,
            'custom_banner_reference' => $bannerPath,
            'game' => $data['game'],
            'game_mode' => $data['game_mode'] ?? null,
            'bracket_format' => $data['bracket_format'] ?? 'double_elimination',
            'package' => $paket,
            'quota' => $quota,
            'price' => $breakdown['biaya_pendaftaran'],
            'platform_fee' => $breakdown['biaya_paket'],
            'start_date' => $data['start_date'] ?? now()->toDateString(),
            'pool_prize' => $pool,
            'payment_method' => $data['payment_method'],
            'payment_account' => $data['payment_account'],
            'status' => 'menunggu_verifikasi',
        ], [
            'organizer_id' => $organizer?->id,
            'organizer_name' => $organizer?->name,
            'organizer_email' => $organizer?->email,
            'is_spotlight' => $paket !== 'reguler',
            'prize_1' => (int) $prizes[0]['amount'],
            'prize_2' => (int) $prizes[1]['amount'],
            'prize_mvp' => (int) $prizes[2]['amount'],
            'commission' => (int) ($breakdown['komisi'] ?? 0),
            'payout_account_type' => $data['payment_method'] ?? null,
            'payout_account_number' => $data['payment_account'] ?? null,
            'brochure_description' => $data['custom_banner_description'] ?? null,
            'design_reference_uri' => $bannerPath,
        ]));

        if ($withPlatformEscrow) {
            EscrowTransaction::create([
                'tournament_id' => $tournament->id,
                'type' => 'platform_fee',
                'amount' => $breakdown['biaya_paket'],
                'status' => 'pending',
                'description' => 'Biaya platform '.$tournament->title,
                'created_by' => $organizer?->name ?? 'Organizer',
                'reference' => 'AH-'.$tournament->id,
                'method' => $data['platform_payment_method'] ?? null,
                'account_type' => $data['payment_method'],
                'account_number' => $data['payment_account'],
            ]);
        }

        return $tournament;
    }

    /**
     * Memulai turnamen jika kuota peserta terpenuhi dan bracket sudah diacak.
     * Mengembalikan pesan error jika syarat belum terpenuhi, atau null bila berhasil.
     */
    public function start(Tournament $tournament): ?string
    {
        if ($tournament->paidRegistrations()->count() < $tournament->quota) {
            return 'Peserta belum penuh. Turnamen belum bisa dimulai.';
        }

        if (! $tournament->matches()->exists()) {
            return 'Acak bracket terlebih dahulu sebelum memulai turnamen.';
        }

        $tournament->update(['status' => 'berjalan']);

        return null;
    }
}
