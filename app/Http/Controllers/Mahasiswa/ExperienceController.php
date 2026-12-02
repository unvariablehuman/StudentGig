<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mahasiswa\ExperienceRequest;
use Illuminate\Http\Request;

/**
 * CRUD pengalaman mahasiswa. Pengalaman diambil lewat relasi user, jadi milik orang lain → 404.
 */
class ExperienceController extends Controller
{
    /** Tambah Pengalaman (Figma 96:831). */
    public function create()
    {
        return view('mahasiswa.profil.pengalaman', ['experience' => null]);
    }

    public function store(ExperienceRequest $request)
    {
        $request->user()->experiences()->create($request->experienceData());

        return redirect()->route('mahasiswa.profil.edit')->with('status', 'Pengalaman ditambahkan.');
    }

    /** Ubah pengalaman: form yang sama dengan Tambah Pengalaman. */
    public function edit(Request $request, int $experience)
    {
        return view('mahasiswa.profil.pengalaman', ['experience' => $request->user()->experiences()->findOrFail($experience)]);
    }

    public function update(ExperienceRequest $request, int $experience)
    {
        $request->user()->experiences()->findOrFail($experience)->update($request->experienceData());

        return redirect()->route('mahasiswa.profil.edit')->with('status', 'Pengalaman diperbarui.');
    }

    public function destroy(Request $request, int $experience)
    {
        $request->user()->experiences()->findOrFail($experience)->delete();

        return redirect()->route('mahasiswa.profil.edit')->with('status', 'Pengalaman dihapus.');
    }
}
