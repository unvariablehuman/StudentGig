<?php

namespace App\Http\Requests\Perusahaan;

use App\Models\PerusahaanProfile;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi Edit Profil Perusahaan. Otorisasi lewat PerusahaanProfilePolicy@update.
 */
class UpdateProfilPerusahaanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->user()->perusahaanProfile);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'industry' => ['required', 'string', 'max:100'],
            'team_size' => ['nullable', Rule::in(array_keys(PerusahaanProfile::TEAM_SIZES))],
            'city' => ['nullable', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:500'],
            'nib' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:1000'],
            'website' => ['nullable', 'url:http,https', 'max:255'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9][0-9\s\-]{7,19}$/'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_logo' => ['nullable', 'boolean'],
        ];
    }
}
