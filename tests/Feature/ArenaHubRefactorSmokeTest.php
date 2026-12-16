<?php

namespace Tests\Feature;

use App\Modules\Authentication\Models\User;
use App\Modules\Registrations\Models\Registration;
use App\Modules\Tournaments\Models\Tournament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArenaHubRefactorSmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_and_auth_pages_render(): void
    {
        $this->get('/')->assertOk();
        $this->get('/login')->assertOk()->assertSee('Masuk ke ArenaHub');
        $this->get('/daftar-turnamen')->assertOk();
    }

    public function test_participant_login_and_profile_flow(): void
    {
        $this->post('/signin', [
            'email' => 'budi.santoso@email.com',
            'password' => 'password',
        ])->assertRedirect(route('peserta.dashboard'));

        $this->assertAuthenticated();

        $this->get('/dashboard/peserta')->assertRedirect(route('profil'));
        $this->get('/profil')->assertOk()->assertSee('Profil Saya');
        $this->get('/pengaturan')->assertOk()->assertSee('Pengaturan & Bantuan');
    }

    public function test_organizer_login_and_dashboard_flow(): void
    {
        $this->post('/signin', [
            'email' => 'organizer@arenahub.id',
            'password' => 'password',
        ])->assertRedirect(route('penyelenggara.dashboard'));

        $this->get('/dashboard/penyelenggara')->assertOk();
        $this->get('/organizer/dashboard')->assertOk();
    }

    public function test_super_admin_auto_login_and_admin_dashboard(): void
    {
        $this->get('/masuk-superadmin')->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
        $this->get('/dashboard/admin')->assertOk();
    }

    public function test_role_protection_blocks_participant_from_admin(): void
    {
        $participant = User::where('email', 'budi.santoso@email.com')->firstOrFail();
        $this->actingAs($participant)->get('/dashboard/admin')->assertForbidden();
    }

    public function test_tournaments_api_returns_json(): void
    {
        $tournament = Tournament::firstOrFail();

        $this->getJson('/api/tournaments')->assertOk()->assertJsonFragment(['id' => $tournament->id]);
        $this->getJson('/api/tournaments/'.$tournament->id)->assertOk()->assertJsonFragment(['id' => $tournament->id]);
    }

    public function test_organizer_can_create_tournament_and_public_can_view_detail(): void
    {
        $organizer = User::where('email', 'organizer@arenahub.id')->firstOrFail();

        $this->actingAs($organizer)->post('/organizer/buat-turnamen', [
            'title' => 'Refactor Cup',
            'description' => 'Turnamen uji refactoring',
            'game' => 'mlbb',
            'game_mode' => '5 vs 5',
            'bracket_format' => 'double_elimination',
            'quota' => '8',
            'payment_method' => 'dana',
            'payment_account' => '081234567890',
            'paket' => 'reguler',
        ])->assertRedirect(route('organizer.turnamen-saya'));

        $this->assertDatabaseHas('tournaments', [
            'title' => 'Refactor Cup',
            'status' => 'menunggu_verifikasi',
        ]);

        $tournament = Tournament::where('title', 'MLBB Campus Championship')->firstOrFail();
        $this->get('/turnamen/'.$tournament->id)->assertOk()->assertSee('MLBB Campus Championship');
    }

    public function test_participant_registration_and_payment_services_work(): void
    {
        $participant = User::where('email', 'budi.santoso@email.com')->firstOrFail();
        $tournament = Tournament::where('status', 'mencari_peserta')->firstOrFail();

        $this->actingAs($participant)->post('/turnamen/'.$tournament->id.'/daftar', [
            'team_name' => 'Tim Uji Refactor',
            'captain_name' => 'Budi Santoso',
            'game_id' => '21948 3317 (2284)',
            'payment_type' => 'qris',
            'account_detail' => 'QRIS',
        ])->assertRedirect(route('detail-turnamen', $tournament->id));

        $registration = Registration::where('team_name', 'Tim Uji Refactor')->firstOrFail();

        $this->post('/turnamen/'.$tournament->id.'/bayar', [
            'registration_id' => $registration->id,
            'metode' => 'qris',
        ])->assertRedirect(route('detail-turnamen', $tournament->id));

        $this->assertDatabaseHas('registrations', [
            'id' => $registration->id,
            'status' => 'paid',
        ]);
        $this->assertDatabaseHas('escrow_transactions', [
            'registration_id' => $registration->id,
            'status' => 'held',
        ]);
    }
}
