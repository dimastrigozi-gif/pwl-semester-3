<?php

namespace App\Modules\Authentication\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Authentication\Requests\SignInRequest;
use App\Modules\Authentication\Services\AuthService;
use Illuminate\Http\Request;

/**
 * Menangani halaman masuk dan keluar ArenaHub.
 */
class AuthController extends Controller
{
    public function __construct(
        private AuthService $authService,
    ) {}

    /**
     * Menampilkan halaman login; mendukung parameter ?demo=superadmin.
     */
    public function loginEntry(Request $request)
    {
        if ($request->query('demo') === 'superadmin') {
            return redirect()->route('superadmin.autologin');
        }

        return view('pages.auth.signin');
    }

    /**
     * Menampilkan form signin.
     */
    public function signInForm()
    {
        return view('pages.auth.signin');
    }

    /**
     * Memproses login lalu mengarahkan pengguna sesuai rolenya.
     */
    public function signIn(SignInRequest $request)
    {
        $user = $this->authService->attemptSignIn(
            $request,
            (string) $request->input('email'),
            (string) $request->input('password')
        );

        if (! $user) {
            return back()->withErrors(['email' => 'Email atau password salah.'])->withInput();
        }

        if ($user->role === 'organizer' || $user->role === 'penyelenggara') {
            return redirect()->route('penyelenggara.dashboard');
        }

        return redirect()->route('peserta.dashboard');
    }

    /**
     * Memproses logout dan mengarahkan kembali ke halaman utama.
     */
    public function logout(Request $request)
    {
        $this->authService->logout($request);

        return redirect()->route('home');
    }
}
