<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user()->load('mahasiswaProfile');
        $applications = $user->applications();

        $stats = [
            'total' => (clone $applications)->count(),
            'thisWeek' => (clone $applications)->where('created_at', '>=', now()->subDays(7))->count(),
            // Dalam proses = sedang ditinjau HR atau sudah masuk shortlist.
            'proses' => (clone $applications)->whereIn('status', ['ditinjau', 'shortlist'])->count(),
            'wawancara' => (clone $applications)->where('status', 'wawancara')->count(),
            'diterima' => (clone $applications)->where('status', 'diterima')->count(),
        ];

        $recentApplications = (clone $applications)
            ->with('jobPosting.company')
            ->latest()
            ->take(5)
            ->get();

        // Kelengkapan profil dari data asli (lihat User::profileCompleteness()).
        $profileCompleteness = $user->profileCompleteness();

        return view('mahasiswa.dashboard', compact('stats', 'recentApplications', 'profileCompleteness'));
    }
}
