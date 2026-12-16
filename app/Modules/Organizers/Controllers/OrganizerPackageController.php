<?php

namespace App\Modules\Organizers\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

/**
 * Menangani halaman informasi paket penyelenggara dan pemilihan paket.
 */
class OrganizerPackageController extends Controller
{
    /**
     * Menampilkan halaman paket penyelenggara.
     */
    public function index()
    {
        return view('pages.public.paket-penyelenggara');
    }

    /**
     * Menyimpan pilihan paket di session lalu mengarahkan ke form buat turnamen.
     */
    public function select(Request $request, $paket)
    {
        $request->session()->put('paket_penyelenggara', $paket);

        return redirect()->route('organizer.buat-turnamen');
    }
}
