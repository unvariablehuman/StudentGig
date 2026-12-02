<?php

namespace App\Http\Requests\Perusahaan;

use App\Models\JobPosting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi form Buat & Ubah lowongan (Figma 11:114). Otorisasi lewat JobPostingPolicy:
 * buat → create, ubah → update (hanya pemilik lowongan).
 */
class JobPostingRequest extends FormRequest
{
    public function authorize(): bool
    {
        $jobPosting = $this->route('jobPosting');

        return $jobPosting
            ? $this->user()->can('update', $jobPosting)
            : $this->user()->can('create', JobPosting::class);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:100'],
            'type' => ['required', Rule::in(array_keys(JobPosting::TYPES))],
            'work_mode' => ['required', Rule::in(array_keys(JobPosting::WORK_MODES))],
            'category' => ['required', Rule::in(array_keys(JobPosting::CATEGORIES))],
            'location' => ['required', 'string', 'max:100'],
            'salary_min' => ['nullable', 'integer', 'min:0', 'max:1000000000', 'required_with:salary_max'],
            'salary_max' => ['nullable', 'integer', 'max:1000000000', 'gte:salary_min'],
            'salary_period' => ['nullable', 'required_with:salary_min', Rule::in(array_keys(JobPosting::SALARY_PERIODS))],
            'hours_per_week' => ['nullable', 'string', 'max:50'],
            'description' => ['required', 'string', 'max:2000'],
            'responsibilities' => ['nullable', 'string', 'max:2000'],
            'requirements' => ['nullable', 'string', 'max:2000'],
            'skills' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(array_keys(JobPosting::STATUSES))],
        ];
    }

    /** Nama field khusus form lowongan (beberapa nama dipakai juga di form lain dengan arti berbeda). */
    public function attributes(): array
    {
        return [
            'title' => 'judul pekerjaan',
            'type' => 'tipe pekerjaan',
            'work_mode' => 'sistem kerja',
            'category' => 'bidang',
            'location' => 'lokasi',
            'salary_min' => 'gaji minimum',
            'salary_max' => 'gaji maksimum',
            'salary_period' => 'periode gaji',
            'hours_per_week' => 'jam kerja',
            'description' => 'deskripsi pekerjaan',
            'responsibilities' => 'tanggung jawab',
            'requirements' => 'persyaratan kandidat',
            'skills' => 'keahlian',
            'status' => 'status',
        ];
    }

    public function messages(): array
    {
        return [
            'salary_max.gte' => 'Gaji maksimum tidak boleh lebih kecil dari gaji minimum.',
            'salary_min.required_with' => 'Isi gaji minimum dulu sebelum gaji maksimum.',
            'salary_period.required_with' => 'Pilih periode gaji (per jam, bulan, atau proyek).',
        ];
    }
}
