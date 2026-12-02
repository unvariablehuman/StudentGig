<?php

namespace App\Http\Requests\Mahasiswa;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi tambah/ubah keahlian. Nama keahlian tidak boleh dobel untuk mahasiswa yang sama.
 */
class SkillRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['name' => trim((string) $this->input('name'))]);
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required', 'string', 'max:50',
                Rule::unique('skills', 'name')
                    ->where('user_id', $this->user()->id)
                    ->ignore($this->route('skill')),
            ],
        ];
    }
}
