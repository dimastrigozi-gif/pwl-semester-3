<?php

namespace App\Modules\Authentication\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Authentication\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function autoLoginSuperAdmin(Request $request)
    {
        $superRoles = ['super_admin', 'SUPER_ADMIN', 'admin'];
        $superEmails = ['admin@arenahub.id', 'admin@turnamen.test'];

        $user = User::query()->whereIn('email', $superEmails)->first();

        if (! $user) {
            $user = User::query()->whereIn('role', $superRoles)->first();
        }

        if (! $user) {
            $user = User::query()->get()->first(fn (User $u) => $u->hasAnyRole($superRoles));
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

        Auth::login($user);
        $request->session()->regenerate();

        $request->session()->put('user', [
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'roles' => $roles,
        ]);

        return redirect()->route('admin.dashboard');
    }

    public function loginEntry(Request $request)
    {
        if ($request->query('demo') === 'superadmin') {
            return redirect()->route('superadmin.autologin');
        }

        return view('pages.auth.signin');
    }

    public function signInForm()
    {
        return view('pages.auth.signin');
    }

    public function signIn(Request $request)
    {
        $request->validate([
            'email' => 'required|string',
            'password' => 'required|string',
        ]);

        $login = strtolower(trim($request->email));
        $allowedEmails = ['budi.santoso@email.com', 'organizer@arenahub.id'];

        $user = User::query()
            ->whereRaw('LOWER(email) = ?', [$login])
            ->orWhereRaw('LOWER(username) = ?', [$login])
            ->first();

        if (! $user || ! Hash::check($request->password, $user->password) || ! in_array(strtolower($user->email), $allowedEmails, true)) {
            return back()->withErrors(['email' => 'Email atau password salah.'])->withInput();
        }

        Auth::login($user);
        $request->session()->regenerate();

        $roles = $user->roles ?: [$user->role];

        $request->session()->put('user', [
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'roles' => $roles,
        ]);

        if ($user->role === 'organizer' || $user->role === 'penyelenggara') {
            return redirect()->route('penyelenggara.dashboard');
        }

        return redirect()->route('peserta.dashboard');
    }

    public function signUpForm()
    {
        return view('pages.auth.signup');
    }

    public function signUp(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:peserta,organizer',
        ]);

        $roles = $request->role === 'organizer' ? ['organizer', 'peserta'] : ['peserta'];

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => strtolower(trim($request->email)),
            'password' => $request->password,
            'role' => $request->role,
            'roles' => $roles,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        $request->session()->put('user', [
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'roles' => $roles,
        ]);

        return redirect()->route('home');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
