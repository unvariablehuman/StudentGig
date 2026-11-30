<?php

namespace Database\Seeders;

use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Data demo, mengikuti contoh di Figma. Aman dijalankan berulang (tidak membuat duplikat).
     * Semua akun demo memakai kata sandi: password
     *
     * - Mahasiswa : jane@studentgig.test
     * - Perusahaan: hr@kreasi.test (Kreasi Studio)
     */
    public function run(): void
    {
        $jane = User::firstWhere('email', 'jane@studentgig.test')
            ?? User::factory()->mahasiswa()->create(['name' => 'Jane Doe', 'email' => 'jane@studentgig.test']);

        // 10 lowongan dari Figma Cari Lowongan (11:108): [perusahaan, kota, judul, tipe, sistem, bidang, gaji min, gaji max, hari lalu]
        $jobs = [
            ['Kreasi Studio', 'Jakarta', 'Junior UI/UX Designer', 'part-time', 'remote', 'desain', 2_500_000, 4_000_000, 2],
            ['Ruang Kreatif', 'Bandung', 'Content Creator', 'part-time', 'hybrid', 'marketing', 1_500_000, 2_500_000, 2],
            ['Orbit Digital', 'Yogyakarta', 'Frontend Developer', 'freelance', 'remote', 'teknologi', 3_000_000, 5_000_000, 2],
            ['Nusa Commerce', 'Jakarta', 'Admin Marketplace', 'part-time', 'hybrid', 'marketing', 1_800_000, 2_500_000, 2],
            ['Pixel House', 'Surabaya', 'Graphic Designer', 'freelance', 'remote', 'desain', 1_000_000, 2_000_000, 2],
            ['Halo Media', 'Jakarta', 'Social Media Specialist', 'part-time', 'hybrid', 'marketing', 2_000_000, 3_000_000, 2],
            ['Frame Creative', 'Bandung', 'Video Editor', 'freelance', 'remote', 'desain', 750_000, 1_500_000, 3],
            ['Campus Connect', 'Jakarta', 'Campus Brand Ambassador', 'part-time', 'on-site', 'marketing', 1_000_000, 2_000_000, 3],
            ['Koding Nusantara', 'Yogyakarta', 'Web Developer Laravel', 'freelance', 'remote', 'teknologi', 3_000_000, 6_000_000, 4],
            ['Cerita Brand', 'Semarang', 'Copywriter', 'freelance', 'remote', 'marketing', 1_000_000, 2_500_000, 5],
        ];

        foreach ($jobs as [$companyName, $city, $title, $type, $mode, $category, $min, $max, $daysAgo]) {
            $email = $companyName === 'Kreasi Studio' ? 'hr@kreasi.test' : str($companyName)->slug().'@studentgig.test';

            $company = User::firstWhere('email', $email)
                ?? User::factory()->perusahaan()->create(['name' => $companyName, 'email' => $email]);

            $job = JobPosting::firstOrNew(['user_id' => $company->id, 'title' => $title]);
            $job->fill([
                'type' => $type, 'work_mode' => $mode, 'category' => $category, 'location' => $city,
                'salary_min' => $min, 'salary_max' => $max, 'status' => 'dibuka',
            ]);
            $job->created_at = now()->subDays($daysAgo);
            $job->save();
        }

        // Lamaran terbaru Jane (Figma Dashboard Mahasiswa 11:110): [judul lowongan, status, tanggal]
        $applications = [
            ['Junior UI/UX Designer', 'ditinjau', '2026-10-18'],
            ['Content Creator', 'wawancara', '2026-10-16'],
            ['Frontend Developer', 'baru', '2026-10-15'],
            ['Graphic Designer', 'shortlist', '2026-10-13'],
            ['Social Media Specialist', 'ditinjau', '2026-10-11'],
        ];

        foreach ($applications as [$title, $status, $date]) {
            $job = JobPosting::where('title', $title)->whereIn('user_id', User::where('role', 'perusahaan')->select('id'))->latest('id')->firstOrFail();

            $application = $job->applications()->firstOrNew(['user_id' => $jane->id]);
            $application->status = $status;
            $application->created_at = $date;
            $application->save();
        }
    }
}
