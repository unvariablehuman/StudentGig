<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mahasiswa\SkillRequest;
use App\Models\Skill;
use Illuminate\Http\Request;

/**
 * CRUD keahlian mahasiswa. Keahlian diambil lewat relasi user, jadi keahlian milik orang lain → 404.
 */
class SkillController extends Controller
{
    /** Tambah Keahlian (Figma 96:792): saran keahlian + keahlian lain + daftar keahlian saya. */
    public function index(Request $request)
    {
        $skills = $request->user()->skills;

        return view('mahasiswa.profil.keahlian', [
            'skills' => $skills,
            'suggestions' => array_values(array_diff(Skill::SUGGESTIONS, $skills->pluck('name')->all())),
        ]);
    }

    public function store(SkillRequest $request)
    {
        $request->user()->skills()->create($request->validated());

        return back()->with('status', "Keahlian \"{$request->validated('name')}\" ditambahkan.");
    }

    public function edit(Request $request, int $skill)
    {
        return view('mahasiswa.profil.keahlian-edit', ['skill' => $request->user()->skills()->findOrFail($skill)]);
    }

    public function update(SkillRequest $request, int $skill)
    {
        $request->user()->skills()->findOrFail($skill)->update($request->validated());

        return redirect()->route('mahasiswa.keahlian.index')->with('status', 'Keahlian diperbarui.');
    }

    public function destroy(Request $request, int $skill)
    {
        $model = $request->user()->skills()->findOrFail($skill);
        $model->delete();

        return back()->with('status', "Keahlian \"{$model->name}\" dihapus.");
    }
}
