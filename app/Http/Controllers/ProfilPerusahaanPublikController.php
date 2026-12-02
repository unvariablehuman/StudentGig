<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

/**
 * Profil perusahaan versi publik (/perusahaan/{id}): info perusahaan + lowongan yang masih dibuka.
 * Dibuka mahasiswa dari Detail Lowongan. ID yang bukan akun perusahaan → 404.
 */
class ProfilPerusahaanPublikController extends Controller
{
    public function __invoke(Request $request, int $company)
    {
        $company = User::where('role', 'perusahaan')->with('perusahaanProfile')->findOrFail($company);
        $this->authorize('view', $company->perusahaanProfile);

        $jobs = $company->jobPostings()->where('status', 'dibuka')->latest()->get();

        return view('perusahaan.publik', ['company' => $company, 'jobs' => $jobs]);
    }
}
