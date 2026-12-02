<?php

namespace Database\Factories;

use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<JobPosting>
 */
class JobPostingFactory extends Factory
{
    public function definition(): array
    {
        $min = fake()->numberBetween(10, 30) * 100_000;

        return [
            'user_id' => User::factory()->perusahaan(),
            'title' => fake()->randomElement([
                'Junior UI/UX Designer', 'Content Creator', 'Frontend Developer', 'Graphic Designer',
                'Social Media Specialist', 'Copywriter', 'Data Entry', 'Video Editor',
            ]),
            'type' => fake()->randomElement(array_keys(JobPosting::TYPES)),
            'work_mode' => fake()->randomElement(array_keys(JobPosting::WORK_MODES)),
            'category' => fake()->randomElement(array_keys(JobPosting::CATEGORIES)),
            'location' => fake()->randomElement(['Jakarta', 'Bandung', 'Yogyakarta', 'Surabaya', 'Malang']),
            'salary_min' => $min,
            'salary_max' => $min + fake()->numberBetween(5, 20) * 100_000,
            'hours_per_week' => fake()->randomElement(['10–15 jam / minggu', '15–20 jam / minggu', '20 jam / minggu']),
            'description' => 'Bergabung dengan tim kecil yang suportif dan kerjakan proyek nyata yang bisa masuk portofoliomu.',
            'responsibilities' => "Mengerjakan tugas mingguan sesuai brief.\nBerkoordinasi dengan tim lewat rapat singkat.\nMelaporkan progres secara berkala.",
            'requirements' => "Mahasiswa aktif semua jurusan.\nBisa mengatur waktu di sela jadwal kuliah.\nKomunikatif dan mau belajar.",
            'skills' => 'Komunikasi, Manajemen waktu',
            'status' => 'dibuka',
        ];
    }

    public function ditutup(): static
    {
        return $this->state(['status' => 'ditutup']);
    }
}
