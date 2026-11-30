<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\JobPosting;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LowonganController extends Controller
{
    /**
     * Cari Lowongan (Figma 11:108): pencarian kata kunci, lokasi, filter tipe/sistem/bidang, dan urutan.
     * Hanya lowongan berstatus "dibuka" yang tampil.
     */
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'lokasi' => ['nullable', 'string', 'max:100'],
            'tipe' => ['nullable', 'array'],
            'tipe.*' => [Rule::in(array_keys(JobPosting::TYPES))],
            'sistem' => ['nullable', 'array'],
            'sistem.*' => [Rule::in(array_keys(JobPosting::WORK_MODES))],
            'bidang' => ['nullable', 'array'],
            'bidang.*' => [Rule::in(array_keys(JobPosting::CATEGORIES))],
            'urut' => ['nullable', Rule::in(['terbaru', 'gaji'])],
        ]);

        $jobs = JobPosting::query()
            ->with('company')
            ->where('status', 'dibuka')
            ->when($filters['q'] ?? null, function ($query, string $q) {
                $query->where(fn ($inner) => $inner
                    ->where('title', 'like', "%{$q}%")
                    ->orWhereHas('company', fn ($company) => $company->where('name', 'like', "%{$q}%")));
            })
            ->when($filters['lokasi'] ?? null, fn ($query, $lokasi) => $query->where('location', $lokasi))
            ->when($filters['tipe'] ?? null, fn ($query, $tipe) => $query->whereIn('type', $tipe))
            ->when($filters['sistem'] ?? null, fn ($query, $sistem) => $query->whereIn('work_mode', $sistem))
            ->when($filters['bidang'] ?? null, fn ($query, $bidang) => $query->whereIn('category', $bidang))
            ->when(
                ($filters['urut'] ?? 'terbaru') === 'gaji',
                fn ($query) => $query->orderByDesc('salary_max'),
                fn ($query) => $query->latest(),
            )
            ->paginate(10)
            ->withQueryString();

        $locations = JobPosting::where('status', 'dibuka')->distinct()->orderBy('location')->pluck('location');

        $activeFilterCount = count($filters['tipe'] ?? []) + count($filters['sistem'] ?? []) + count($filters['bidang'] ?? []);

        return view('mahasiswa.lowongan.index', compact('jobs', 'filters', 'locations', 'activeFilterCount'));
    }
}
