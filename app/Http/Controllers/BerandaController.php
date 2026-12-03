<?php

namespace App\Http\Controllers;

use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BerandaController extends Controller
{
    /**
     * Beranda: cuplikan 3 lowongan dibuka terbaru dan angka singkat dari database.
     * Terbuka untuk tamu dan user yang sudah login; user login melihat tombol "Buka dashboard".
     */
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $open = JobPosting::where('status', 'dibuka');

        return view('beranda', [
            'user' => $user,
            'dashboardUrl' => $user ? route($user->dashboardRoute()) : null,
            'jobs' => (clone $open)->with('company.perusahaanProfile')->latest()->latest('id')->take(3)->get(),
            'openCount' => (clone $open)->count(),
            'companyCount' => User::where('role', 'perusahaan')->count(),
        ]);
    }
}
