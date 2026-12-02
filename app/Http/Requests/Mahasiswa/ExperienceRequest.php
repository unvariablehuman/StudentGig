<?php

namespace App\Http\Requests\Mahasiswa;

use App\Models\Experience;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi tambah/ubah pengalaman (Figma 96:831).
 * Bulan dikirim dari <input type="month"> (format YYYY-MM). Selesai boleh kosong kalau "masih berlangsung".
 */
class ExperienceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:100'],
            'organization' => ['required', 'string', 'max:100'],
            'type' => ['required', Rule::in(array_keys(Experience::TYPES))],
            'location' => ['nullable', 'string', 'max:100'],
            'start_date' => ['required', 'date_format:Y-m'],
            'is_current' => ['nullable', 'boolean'],
            'end_date' => ['nullable', 'required_unless:is_current,1', 'date_format:Y-m', 'after_or_equal:start_date'],
            'description' => ['nullable', 'string', 'max:500'],
            'link' => ['nullable', 'url:http,https', 'max:255'],
        ];
    }

    /** Data siap simpan: bulan → tanggal 1, selesai dikosongkan kalau masih berlangsung. */
    public function experienceData(): array
    {
        $data = $this->safe()->except(['is_current']);
        $data['start_date'] .= '-01';
        $data['end_date'] = $this->boolean('is_current') || empty($data['end_date']) ? null : $data['end_date'].'-01';

        return $data;
    }
}
