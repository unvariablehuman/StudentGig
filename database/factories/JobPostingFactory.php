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
            'status' => 'dibuka',
        ];
    }

    public function ditutup(): static
    {
        return $this->state(['status' => 'ditutup']);
    }
}
