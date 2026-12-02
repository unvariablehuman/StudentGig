<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mahasiswa\UpdateProfilRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    /** Profil Mahasiswa (Figma 11:111). */
    public function show(Request $request)
    {
        $user = $request->user()->load(['mahasiswaProfile', 'skills', 'experiences']);

        return view('mahasiswa.profil.show', ['student' => $user]);
    }

    /** Edit Profil (Figma 33:551): informasi pribadi + pengelola keahlian & pengalaman. */
    public function edit(Request $request)
    {
        $user = $request->user()->load(['mahasiswaProfile', 'skills', 'experiences']);

        return view('mahasiswa.profil.edit', ['student' => $user, 'profile' => $user->mahasiswaProfile]);
    }

    public function update(UpdateProfilRequest $request)
    {
        $user = $request->user();
        $data = $request->validated();

        $user->update(['name' => $data['name'], 'email' => $data['email']]);

        $profile = $user->mahasiswaProfile()->firstOrNew();
        $profile->fill(collect($data)->only(['phone', 'university', 'major', 'semester', 'city', 'bio', 'portfolio_url'])->all());

        // Foto: ganti (hapus file lama) atau hapus sesuai pilihan. File disimpan di storage/app/public/foto-profil.
        if ($request->hasFile('photo') || $request->boolean('remove_photo')) {
            if ($profile->photo_path) {
                Storage::disk('public')->delete($profile->photo_path);
            }
            $profile->photo_path = $request->hasFile('photo')
                ? $request->file('photo')->store('foto-profil', 'public')
                : null;
        }

        $profile->save();

        return redirect()->route('mahasiswa.profil')->with('status', 'Profil berhasil disimpan.');
    }
}
