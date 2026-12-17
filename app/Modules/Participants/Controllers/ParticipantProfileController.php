<?php

namespace App\Modules\Participants\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Participants\Services\ParticipantProfileService;

/**
 * Menangani halaman profil dan pengaturan akun peserta.
 */
class ParticipantProfileController extends Controller
{
    public function __construct(
        private ParticipantProfileService $profileService,
    ) {}

    /**
     * Menampilkan profil pengguna yang sedang login.
     */
    public function profil()
    {
        return view('participant.profile.index', [
            'user' => $this->profileService->profileData(),
        ]);
    }

    /**
     * Menampilkan halaman pengaturan dan bantuan peserta.
     */
    public function pengaturanBantuan()
    {
        return view('participant.settings.index', [
            'user' => $this->profileService->settingsData(),
        ]);
    }
}
