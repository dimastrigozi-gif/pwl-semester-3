<?php

namespace App\Modules\Authentication\Services;

use App\Modules\Authentication\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * Layanan autentikasi ArenaHub.
 * Menangani login, registrasi, logout, dan auto-login Super Admin untuk demo,
 * termasuk penulisan data user ke session agar komponen navbar tetap bekerja.
 */
class AuthService
{
    /**
     * Mencari akun Super Admin; jika belum ada, buat akun demo secara otomatis.
     */
    public function findOrCreateSuperAdmin(Request $request): User
    {
        $superRoles = ['super_admin', 'SUPER_ADMIN', 'admin'];
        $superEmails = ['admin@arenahub.id', 'admin@turnamen.test'];

        $user = User::query()->whereIn('email', $superEmails)->first();

        if (! $user) {
            $user = User::query()->whereIn('role', $superRoles)->first();
        }

        if (! $user) {
            $user = User::query()->get()->first(fn (User $item) => $item->hasAnyRole($superRoles));
        }

        if (! $user) {
            $username = 'superadmin';
            if (User::where('username', $username)->exists()) {
                $username = 'superadmin-'.now()->timestamp;
            }

            $user = User::firstOrCreate(
                ['email' => 'admin@arenahub.id'],
                [
                    'name' => 'Super Admin',
                    'username' => $username,
                    'password' => Hash::make('password'),
                    'role' => 'super_admin',
                    'roles' => ['super_admin'],
                ]
            );
        }

        $roles = $user->allRoles();
        if (! in_array('super_admin', $roles, true)) {
            $roles[] = 'super_admin';
        }
        $roles = array_values(array_unique($roles));

        $user->forceFill([
            'role' => 'super_admin',
            'roles' => $roles,
        ])->save();

        $this->loginAndStoreSession($request, $user, $roles);

        return $user;
    }

    /**
     * Mencoba login berdasarkan email/username dan password.
     * Mengembalikan null jika akun tidak valid atau tidak termasuk akun demo yang diizinkan.
     */
    public function attemptSignIn(Request $request, string $identifier, string $password): ?User
    {
        $login = strtolower(trim($identifier));
        $allowedEmails = ['budi.santoso@email.com', 'organizer@arenahub.id'];

        $user = User::query()
            ->whereRaw('LOWER(email) = ?', [$login])
            ->orWhereRaw('LOWER(username) = ?', [$login])
            ->first();

        if (! $user || ! Hash::check($password, $user->password) || ! in_array(strtolower($user->email), $allowedEmails, true)) {
            return null;
        }

        $roles = $user->roles ?: [$user->role];

        $this->loginAndStoreSession($request, $user, $roles);

        return $user;
    }

    /**
     * Mendaftarkan akun baru lalu langsung login.
     */
    public function register(Request $request, array $data): User
    {
        $roles = $data['role'] === 'organizer' ? ['organizer', 'peserta'] : ['peserta'];

        $user = User::create([
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => strtolower(trim($data['email'])),
            'password' => $data['password'],
            'role' => $data['role'],
            'roles' => $roles,
        ]);

        $this->loginAndStoreSession($request, $user, $roles);

        return $user;
    }

    /**
     * Menghapus sesi login pengguna.
     */
    public function logout(Request $request): void
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    /**
     * Login ke guard Laravel, regenerasi session, dan simpan ringkasan user untuk tampilan.
     */
    private function loginAndStoreSession(Request $request, User $user, array $roles): void
    {
        Auth::login($user);
        $request->session()->regenerate();

        $request->session()->put('user', [
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'roles' => $roles,
        ]);
    }
}
