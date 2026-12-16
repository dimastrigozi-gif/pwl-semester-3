<?php

namespace App\Modules\Authentication\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Authentication\Requests\SignUpRequest;
use App\Modules\Authentication\Services\AuthService;

/**
 * Menangani pendaftaran akun peserta dan penyelenggara baru.
 */
class SignUpController extends Controller
{
    public function __construct(
        private AuthService $authService,
    ) {}

    /**
     * Menampilkan form pendaftaran.
     */
    public function signUpForm()
    {
        return view('pages.auth.signup');
    }

    /**
     * Menyimpan akun baru lalu langsung login dan membuka halaman utama.
     */
    public function signUp(SignUpRequest $request)
    {
        $this->authService->register($request, $request->validated());

        return redirect()->route('home');
    }
}
