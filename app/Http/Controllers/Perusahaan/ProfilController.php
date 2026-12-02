<?php

namespace App\Http\Controllers\Perusahaan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Perusahaan\UpdateProfilPerusahaanRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Profil Perusahaan versi HR (Figma 11:112). Otorisasi lewat PerusahaanProfilePolicy.
 */
class ProfilController extends Controller
{
    public function show(Request $request)
    {
        $company = $request->user()->load('perusahaanProfile');
        $this->authorize('update', $company->perusahaanProfile);

        return view('perusahaan.profil.show', [
            'company' => $company,
            'openJobs' => $company->jobPostings()->where('status', 'dibuka')->count(),
        ]);
    }

    public function edit(Request $request)
    {
        $company = $request->user()->load('perusahaanProfile');
        $this->authorize('update', $company->perusahaanProfile);

        return view('perusahaan.profil.edit', ['company' => $company, 'profile' => $company->perusahaanProfile]);
    }

    /** Otorisasi & validasi dijalankan oleh UpdateProfilPerusahaanRequest sebelum method ini dipanggil. */
    public function update(UpdateProfilPerusahaanRequest $request)
    {
        $company = $request->user();
        $profile = $company->perusahaanProfile;
        $data = $request->validated();

        $company->update(['name' => $data['name']]);
        $profile->fill(collect($data)->except(['name', 'logo', 'remove_logo'])->all());

        // Logo: ganti (hapus file lama) atau hapus sesuai pilihan. File di storage/app/public/logo-perusahaan.
        if ($request->hasFile('logo') || $request->boolean('remove_logo')) {
            if ($profile->logo_path) {
                Storage::disk('public')->delete($profile->logo_path);
            }
            $profile->logo_path = $request->hasFile('logo')
                ? $request->file('logo')->store('logo-perusahaan', 'public')
                : null;
        }

        $profile->save();

        return redirect()->route('perusahaan.profil')->with('status', 'Profil perusahaan berhasil disimpan.');
    }
}
