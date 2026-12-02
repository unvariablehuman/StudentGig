<?php

namespace App\Http\Controllers\Perusahaan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Perusahaan\JobPostingRequest;
use App\Models\JobPosting;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Kelola lowongan milik perusahaan (Buat Lowongan = Figma 11:114; daftar kelola tidak ada di Figma).
 * Otorisasi lewat JobPostingPolicy: lowongan perusahaan lain → 403.
 */
class LowonganController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'status' => ['nullable', Rule::in(array_keys(JobPosting::STATUSES))],
        ]);
        $status = $filters['status'] ?? null;

        $jobs = $request->user()->jobPostings();
        $counts = (clone $jobs)->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        $list = (clone $jobs)
            ->withCount('applications')
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('perusahaan.lowongan.index', [
            'jobs' => $list,
            'status' => $status,
            'counts' => $counts,
            'total' => $counts->sum(),
        ]);
    }

    public function create()
    {
        $this->authorize('create', JobPosting::class);

        return view('perusahaan.lowongan.form', ['job' => null]);
    }

    public function store(JobPostingRequest $request)
    {
        $job = $request->user()->jobPostings()->create($request->validated());

        return redirect()->route('perusahaan.lowongan.index')->with('status', $job->isOpen()
            ? "Lowongan \"{$job->title}\" dipublikasikan dan sudah tampil di Cari Lowongan."
            : "Lowongan \"{$job->title}\" disimpan dengan status Ditutup (belum tampil ke mahasiswa).");
    }

    /** Pratinjau lowongan versi HR (seperti yang dilihat mahasiswa) + ringkasan pelamar. */
    public function show(JobPosting $jobPosting)
    {
        $this->authorize('update', $jobPosting);

        return view('perusahaan.lowongan.show', [
            'job' => $jobPosting->loadCount('applications'),
        ]);
    }

    public function edit(JobPosting $jobPosting)
    {
        $this->authorize('update', $jobPosting);

        return view('perusahaan.lowongan.form', ['job' => $jobPosting]);
    }

    public function update(JobPostingRequest $request, JobPosting $jobPosting)
    {
        $jobPosting->update($request->validated());

        return redirect()->route('perusahaan.lowongan.index')->with('status', "Lowongan \"{$jobPosting->title}\" diperbarui.");
    }

    /** Tutup ↔ Buka. Lowongan ditutup hilang dari Cari Lowongan & tidak bisa dilamar, tapi tetap ada di Lamaran saya. */
    public function toggle(JobPosting $jobPosting)
    {
        $this->authorize('update', $jobPosting);

        $jobPosting->update(['status' => $jobPosting->isOpen() ? 'ditutup' : 'dibuka']);

        return back()->with('status', $jobPosting->isOpen()
            ? "Lowongan \"{$jobPosting->title}\" dibuka kembali."
            : "Lowongan \"{$jobPosting->title}\" ditutup.");
    }

    /** Hapus hanya lowongan tanpa pelamar — dicek dengan aturan validasi bawaan (max:0). */
    public function destroy(Request $request, JobPosting $jobPosting)
    {
        $this->authorize('delete', $jobPosting);

        $request->merge(['jumlah_pelamar' => $jobPosting->applications()->count()]);
        $request->validate(
            ['jumlah_pelamar' => ['integer', 'max:0']],
            ['jumlah_pelamar.max' => 'Lowongan yang sudah punya pelamar tidak bisa dihapus. Tutup saja.'],
        );

        $jobPosting->delete();

        return redirect()->route('perusahaan.lowongan.index')->with('status', "Lowongan \"{$jobPosting->title}\" dihapus.");
    }
}
