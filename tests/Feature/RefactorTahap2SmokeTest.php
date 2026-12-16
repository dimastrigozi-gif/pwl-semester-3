<?php

namespace Tests\Feature;

use App\Modules\Authentication\Models\User;
use App\Modules\Matches\Models\TournamentMatch;
use App\Modules\Payments\Models\EscrowTransaction;
use App\Modules\Tournaments\Models\Tournament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pengujian regresi tahap 2: memastikan seluruh halaman role dan
 * alur bisnis utama tetap berjalan setelah modularisasi controller.
 */
class RefactorTahap2SmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_semua_halaman_publik_dan_auth_dapat_dirender(): void
    {
        $tournament = Tournament::where('title', 'MLBB Campus Championship')->firstOrFail();

        $this->get('/')->assertOk();
        $this->get('/daftar-turnamen?game=mlbb')->assertOk();
        $this->get('/turnamen')->assertOk();
        $this->get('/cari-turnamen?q=MLBB&game=mlbb')->assertOk();
        $this->get('/tentang')->assertOk();
        $this->get('/paket-penyelenggara')->assertOk();
        $this->get('/turnamen/'.$tournament->id)->assertOk();
        $this->get('/turnamen/mlbb-16-team')->assertOk();
        $this->get('/tournaments/demo')->assertOk();
        $this->get('/login')->assertOk();
        $this->get('/signin')->assertOk();
        $this->get('/signup')->assertOk();
    }

    public function test_tamu_tidak_bisa_membuka_area_berrole(): void
    {
        $this->get('/dashboard/admin')->assertRedirect(route('signin'));
        $this->get('/dashboard/penyelenggara')->assertRedirect(route('signin'));
        $this->get('/organizer/dashboard')->assertRedirect(route('signin'));
        $this->get('/pengaturan')->assertRedirect(route('signin'));
    }

    public function test_peserta_murni_tidak_bisa_membuka_area_admin_dan_penyelenggara(): void
    {
        $peserta = User::create([
            'name' => 'Peserta Murni',
            'username' => 'pesertamurni',
            'email' => 'peserta.murni@example.test',
            'password' => 'password',
            'role' => 'peserta',
            'roles' => ['peserta'],
        ]);

        $this->actingAs($peserta)->get('/dashboard/admin')->assertForbidden();
        $this->actingAs($peserta)->get('/dashboard/penyelenggara')->assertForbidden();
        $this->actingAs($peserta)->get('/organizer/dashboard')->assertForbidden();
        $this->actingAs($peserta)->get('/dashboard/peserta')->assertRedirect(route('profil'));
    }

    public function test_semua_halaman_peserta_dapat_dirender(): void
    {
        $peserta = User::where('email', 'budi.santoso@email.com')->firstOrFail();
        $tournament = Tournament::where('status', 'mencari_peserta')->firstOrFail();

        $this->actingAs($peserta)->get('/dashboard')->assertOk();
        $this->actingAs($peserta)->get('/dashboard/peserta')->assertRedirect(route('profil'));
        $this->actingAs($peserta)->get('/profil')->assertOk();
        $this->actingAs($peserta)->get('/pengaturan')->assertOk();
        $this->actingAs($peserta)->get('/turnamen-saya')->assertOk();
        $this->actingAs($peserta)->get('/jadwal')->assertOk();
        $this->actingAs($peserta)->get('/turnamen/'.$tournament->id.'/daftar')->assertOk();
        $this->actingAs($peserta)->get('/turnamen/'.$tournament->id.'/bayar')->assertOk();
        $this->actingAs($peserta)->post('/dashboard/peserta/notifikasi/read')->assertOk()->assertJson(['ok' => true]);
    }

    public function test_semua_halaman_penyelenggara_dan_aksi_bracket_berjalan(): void
    {
        $organizer = User::where('email', 'organizer@arenahub.id')->firstOrFail();
        $tournament = Tournament::where('title', 'MLBB Campus Championship')->firstOrFail();

        $this->actingAs($organizer)->get('/dashboard/penyelenggara')->assertOk();
        $this->actingAs($organizer)->get('/organizer/dashboard')->assertOk();
        $this->actingAs($organizer)->get('/organizer/turnamen-saya')->assertOk();
        $this->actingAs($organizer)->get('/organizer/buat-turnamen')->assertOk();
        $this->actingAs($organizer)->get('/organizer/turnamen/'.$tournament->id.'/bracket')->assertOk();

        $this->actingAs($organizer)
            ->post('/organizer/turnamen/'.$tournament->id.'/bracket')
            ->assertRedirect(route('organizer.bracket', $tournament->id));

        $match = TournamentMatch::where('tournament_id', $tournament->id)->firstOrFail();

        $this->actingAs($organizer)
            ->post('/organizer/match/'.$match->id.'/room', [
                'room_id' => 'ROOM-REFACTOR',
                'room_password' => 'rahasia',
            ])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('tournament_matches', [
            'id' => $match->id,
            'room_id' => 'ROOM-REFACTOR',
        ]);

        $winnerId = $match->team1_id;

        $this->actingAs($organizer)
            ->post('/organizer/match/'.$match->id.'/winner', ['winner_id' => $winnerId])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('tournament_matches', [
            'id' => $match->id,
            'winner_id' => $winnerId,
        ]);

        $this->actingAs($organizer)
            ->post('/organizer/turnamen/'.$tournament->id.'/mulai')
            ->assertRedirect(route('organizer.bracket', $tournament->id));

        $this->assertDatabaseHas('tournaments', [
            'id' => $tournament->id,
            'status' => 'berjalan',
        ]);
    }

    public function test_semua_halaman_admin_dan_aksi_verifikasi_pencairan_berjalan(): void
    {
        $admin = User::where('email', 'admin@arenahub.id')->firstOrFail();
        $tournament = Tournament::where('title', 'MLBB Sultan Cup')->firstOrFail();
        $prize = EscrowTransaction::where('type', 'prize')->where('status', 'pending')->firstOrFail();

        $this->actingAs($admin)->get('/dashboard/admin')->assertOk();
        $this->actingAs($admin)->get('/dashboard/admin/turnamen')->assertOk();
        $this->actingAs($admin)->get('/dashboard/admin/turnamen/'.$tournament->id)->assertOk();
        $this->actingAs($admin)->get('/dashboard/admin/user')->assertOk();
        $this->actingAs($admin)->get('/dashboard/admin/aktivitas')->assertOk();
        $this->actingAs($admin)->get('/dashboard/admin/laporan')->assertOk();
        $this->actingAs($admin)->get('/dashboard/admin/pengaturan')->assertOk();

        $this->actingAs($admin)
            ->post('/dashboard/admin/turnamen/'.$tournament->id.'/verifikasi')
            ->assertRedirect(route('admin.dashboard'));

        $this->assertDatabaseHas('tournaments', [
            'id' => $tournament->id,
            'status' => 'mencari_peserta',
        ]);

        $this->actingAs($admin)
            ->post('/dashboard/admin/pencairan/'.$prize->id.'/cairkan')
            ->assertRedirect(route('admin.dashboard'));

        $this->assertDatabaseHas('escrow_transactions', [
            'id' => $prize->id,
            'status' => 'released',
        ]);
    }
}
