<?php

namespace App\Http\Controllers\Perusahaan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Perusahaan\UpdateApplicationStatusRequest;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Kelola Pelamar (Figma 11:115) & Profil Pelamar (Figma 33:435).
 * HR hanya melihat lamaran ke lowongan miliknya sendiri (ApplicationPolicy).
 */
class PelamarController extends Controller
{
    public function index(Request $request)
    {
        $company = $request->user();

        $filters = $request->validate([
            'lowongan' => ['nullable', 'integer', Rule::exists('job_postings', 'id')->where('user_id', $company->id)],
            'status' => ['nullable', Rule::in(Application::STATUSES)],
            'q' => ['nullable', 'string', 'max:100'],
        ]);
        $status = $filters['status'] ?? null;

        // Semua lamaran ke lowongan perusahaan ini, sesuai filter lowongan & nama (belum filter status).
        $base = Application::query()
            ->whereHas('jobPosting', fn ($query) => $query->where('user_id', $company->id))
            ->when($filters['lowongan'] ?? null, fn ($query, $id) => $query->where('job_posting_id', $id))
            ->when($filters['q'] ?? null, fn ($query, $q) => $query->whereHas('student', fn ($student) => $student->where('name', 'like', '%'.$q.'%')));

        $counts = (clone $base)->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        $applications = (clone $base)
            ->with(['student.mahasiswaProfile', 'jobPosting'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('perusahaan.pelamar.index', [
            'applications' => $applications,
            'filters' => $filters,
            'status' => $status,
            'counts' => $counts,
            'total' => $counts->sum(),
            'hasApplicants' => Application::whereHas('jobPosting', fn ($query) => $query->where('user_id', $company->id))->exists(),
            'jobOptions' => $company->jobPostings()->latest()->pluck('title', 'id')->all(),
        ]);
    }

    /** Profil Pelamar: profil mahasiswa + info lamaran. Hanya untuk lamaran ke lowongan sendiri. */
    public function show(Application $application)
    {
        $this->authorize('view', $application);

        $application->load(['jobPosting', 'student.mahasiswaProfile', 'student.skills', 'student.experiences']);

        return view('perusahaan.pelamar.show', ['application' => $application, 'student' => $application->student]);
    }

    public function updateStatus(UpdateApplicationStatusRequest $request, Application $application)
    {
        $application->update(['status' => $request->validated('status')]);

        return back()->with('status', "Status diperbarui: {$application->student->name} sekarang berstatus {$application->statusLabel()}.");
    }
}
