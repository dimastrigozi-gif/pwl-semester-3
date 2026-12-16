<?php

namespace App\Modules\Participants\Services;

/**
 * Menyiapkan data profil dan pengaturan peserta untuk tampilan Blade.
 */
class ParticipantProfileService
{
    /**
     * Mengambil data profil pengguna login atau fallback session.
     */
    public function profileData(): array
    {
        $user = auth()->user();

        return $user ? $user->toArray() : session('user');
    }

    /**
     * Menyiapkan data halaman pengaturan dengan nilai bawaan demo bila data kosong.
     */
    public function settingsData(): array
    {
        $authUser = auth()->user();

        return $authUser ? [
            'name' => $authUser->name ?: 'Budi Santoso',
            'email' => $authUser->email ?: 'budi.santoso@email.com',
            'username' => $authUser->username ?: 'WolfBud',
            'phone' => $authUser->phone ?: '0812-8899-7788',
            'game_id' => $authUser->game_id ?: '21948 3317 (2284)',
            'role' => $authUser->role ?: 'peserta',
            'roles' => method_exists($authUser, 'allRoles') ? $authUser->allRoles() : ($authUser->roles ?: ['peserta']),
        ] : [
            'name' => 'Budi Santoso',
            'email' => 'budi.santoso@email.com',
            'username' => 'WolfBud',
            'phone' => '0812-8899-7788',
            'game_id' => '21948 3317 (2284)',
            'role' => 'peserta',
            'roles' => ['peserta', 'organizer'],
        ];
    }
}
