<?php

namespace App\Http\Controllers\Perusahaan;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\JobPosting;
use Illuminate\Http\Request;

/** Dashboard HR (Figma 11:113). Semua angka dari data perusahaan yang sedang login. */
class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $company = $request->user()->load('perusahaanProfile');

        $openJobs = $company->jobPostings()
            ->where('status', 'dibuka')
            ->withCount('applications')
            ->latest()
            ->get();

        $applications = Application::whereHas('jobPosting', fn ($query) => $query->where('user_id', $company->id));

        // Catatan kartu "Lowongan dibuka": rincian per jenis, mis. "2 part-time · 1 freelance".
        $openByType = $openJobs->countBy('type')
            ->map(fn ($count, $type) => $count.' '.strtolower(JobPosting::TYPES[$type] ?? $type))
            ->join(' · ');

        $stats = [
            'open' => $openJobs->count(),
            'openNote' => $openByType !== '' ? $openByType : 'Belum ada lowongan dibuka',
            'total' => (clone $applications)->count(),
            'thisWeek' => (clone $applications)->where('created_at', '>=', now()->subDays(7))->count(),
            'baru' => (clone $applications)->where('status', 'baru')->count(),
            'wawancara' => (clone $applications)->where('status', 'wawancara')->count(),
        ];

        return view('perusahaan.dashboard', [
            'company' => $company,
            'hasJobs' => $company->jobPostings()->exists(),
            'profileComplete' => (bool) $company->perusahaanProfile?->isComplete(),
            'stats' => $stats,
            'openJobs' => $openJobs->take(5),
            'moreOpenJobs' => max(0, $openJobs->count() - 5),
            'recentApplications' => (clone $applications)->with(['student.mahasiswaProfile', 'jobPosting'])->latest()->take(5)->get(),
        ]);
    }
}
