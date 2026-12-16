<?php

namespace App\Modules\Admin\Services;

use App\Modules\Authentication\Models\User;

/**
 * Menyiapkan daftar pengguna untuk halaman manajemen user admin.
 */
class AdminUserService
{
    /**
     * Mengambil seluruh user beserta label role dan inisialnya.
     */
    public function users(): array
    {
        return User::query()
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
    }
}
