<?php

namespace Database\Factories;

use App\Models\Experience;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Experience>
 */
class ExperienceFactory extends Factory
{
    public function definition(): array
    {
        $start = fake()->dateTimeBetween('-2 years', '-3 months');

        return [
            'user_id' => User::factory()->mahasiswa(),
            'title' => fake()->randomElement(['UI/UX Designer', 'Graphic Designer', 'Ketua Divisi Acara', 'Content Writer']),
            'organization' => fake()->randomElement(['BEM Fakultas', 'Himpunan Mahasiswa', 'UX Challenge 2026', 'Komunitas Kampus']),
            'type' => fake()->randomElement(array_keys(Experience::TYPES)),
            'location' => 'Jakarta',
            'start_date' => $start->format('Y-m-01'),
            'end_date' => null,
            'description' => 'Merancang materi visual dan berkoordinasi dengan tim untuk acara kampus.',
            'link' => null,
        ];
    }
}
