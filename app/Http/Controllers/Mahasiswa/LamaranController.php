<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Lamaran saya (tidak ada di Figma): daftar semua lamaran mahasiswa, filter status, batalkan lamaran.
 */
class LamaranController extends Controller
{
    /** Urutan tab: [status di database => label untuk mahasiswa]. */
    public const TABS = [
        'baru' => 'Terkirim',
        'ditinjau' => 'Ditinjau',
        'shortlist' => 'Shortlist',
        'wawancara' => 'Wawancara',
    ];

    public function index(Request $request)
    {
        $filters = $request->validate([
            'status' => ['nullable', Rule::in(Application::STATUSES)],
        ]);
        $status = $filters['status'] ?? null;

        $applications = $request->user()->applications();

        // Jumlah per status untuk label tab.
        $counts = (clone $applications)->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        $list = (clone $applications)
            ->with('jobPosting.company')
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('mahasiswa.lamaran.index', [
            'applications' => $list,
            'status' => $status,
            'counts' => $counts,
            'total' => $counts->sum(),
            'tabs' => self::TABS,
        ]);
    }

    /**
     * Batalkan lamaran. Hanya lamaran milik sendiri (selain itu 404) dan hanya yang masih "Terkirim"
     * (status baru) — divalidasi dengan aturan bawaan Rule::in.
     */
    public function destroy(Request $request, int $application)
    {
        $model = $request->user()->applications()->with('jobPosting')->findOrFail($application);

        $request->merge(['lamaran' => $model->status]);
        $request->validate(['lamaran' => [Rule::in(['baru'])]]);

        $model->delete();

        return back()->with('status', "Lamaran untuk {$model->jobPosting->title} dibatalkan.");
    }
}
