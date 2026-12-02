<?php

namespace App\Http\Requests\Perusahaan;

use App\Models\Application;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Ubah status lamaran oleh HR (Kelola Pelamar & Profil Pelamar). */
class UpdateApplicationStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('application'));
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(Application::STATUSES)],
        ];
    }

    public function attributes(): array
    {
        return ['status' => 'status lamaran'];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Pilih status lamaran.',
            'status.in' => 'Status lamaran yang dipilih tidak valid.',
        ];
    }
}
