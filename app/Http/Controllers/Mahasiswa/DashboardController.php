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
            'ditinjau' => (clone $applications)->where('status', 'ditinjau')->count(),
            'wawancara' => (clone $applications)->where('status', 'wawancara')->count(),
            'shortlist' => (clone $applications)->where('status', 'shortlist')->count(),
        ];

        $recentApplications = (clone $applications)
            ->with('jobPosting.company')
            ->latest()
            ->take(5)
            ->get();

        // Kelengkapan profil dari field yang sudah ada. Daftar ini bertambah saat halaman Profil dibuat.
        $checklist = [
            filled($user->name),
            filled($user->email),
            filled($user->mahasiswaProfile?->phone),
        ];
        $profileCompleteness = (int) round(count(array_filter($checklist)) / count($checklist) * 100);

        return view('mahasiswa.dashboard', compact('stats', 'recentApplications', 'profileCompleteness'));
    }
}
