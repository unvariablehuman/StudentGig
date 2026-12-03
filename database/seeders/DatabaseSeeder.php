<?php

namespace Database\Seeders;

use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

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

        // Profil Jane (Figma Profil Mahasiswa 11:111 & Edit Profil 33:551). Foto sengaja kosong → avatar inisial.
        $jane->mahasiswaProfile()->updateOrCreate([], [
            'phone' => '+62 812 3456 7890',
            'university' => 'Universitas Negeri Jakarta',
            'major' => 'DKV',
            'semester' => 6,
            'city' => 'Jakarta, Indonesia',
            'bio' => 'Saya suka mengubah ide menjadi pengalaman digital yang sederhana, menarik, dan mudah digunakan. Tertarik pada UI/UX dan desain produk.',
            'portfolio_url' => 'https://behance.net/janedoe',
            'photo_path' => $this->demoImage('avatars/jane.svg', 'foto-profil/demo-jane.svg'),
        ]);

        foreach (['Figma', 'UI/UX Design', 'UX Research', 'Prototyping', 'Adobe Illustrator'] as $skill) {
            $jane->skills()->firstOrCreate(['name' => $skill]);
        }

        $experiences = [
            ['UI/UX Designer', 'BEM Fakultas', 'organisasi', '2026-02-01', null, 'Merancang website acara kampus, menyusun design system, dan membuat prototipe bersama tim kreatif.'],
            ['Lead Designer', 'UX Challenge 2026', 'lomba', '2026-07-01', '2026-09-01', 'Memimpin tim merancang konsep antarmuka dan mempresentasikan solusi di babak final.'],
            ['Graphic Designer', 'Himpunan Mahasiswa', 'organisasi', '2025-08-01', '2026-01-01', 'Membuat materi publikasi untuk acara dan media sosial himpunan.'],
        ];
        foreach ($experiences as [$title, $organization, $type, $start, $end, $description]) {
            $jane->experiences()->updateOrCreate(
                ['title' => $title, 'organization' => $organization],
                ['type' => $type, 'location' => 'Jakarta', 'start_date' => $start, 'end_date' => $end, 'description' => $description],
            );
        }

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

        // Isi detail per bidang. Lowongan Kreasi Studio memakai teks persis dari Figma Detail Lowongan (11:109).
        $details = [
            'desain' => [
                'description' => 'Bantu tim kreatif kami menghasilkan visual yang rapi dan konsisten untuk berbagai kebutuhan klien.',
                'responsibilities' => "Membuat desain sesuai brief dan identitas brand.\nMenyiapkan beberapa alternatif desain untuk direview.\nMerapikan file dan aset agar mudah dipakai tim.",
                'requirements' => "Mahasiswa aktif DKV atau bidang terkait.\nMemiliki portofolio desain.\nTerbuka terhadap masukan dan revisi.",
            ],
            'teknologi' => [
                'description' => 'Kerjakan fitur nyata bersama tim engineer kami dan belajar alur kerja pengembangan perangkat lunak.',
                'responsibilities' => "Mengembangkan fitur sesuai spesifikasi.\nMemperbaiki bug yang dilaporkan pengguna.\nMenulis kode yang rapi dan mudah dibaca.",
                'requirements' => "Mahasiswa aktif Informatika, Sistem Informasi, atau bidang terkait.\nPaham dasar Git.\nMampu bekerja secara mandiri dari jarak jauh.",
            ],
            'marketing' => [
                'description' => 'Bantu kami menjangkau lebih banyak orang lewat konten dan kampanye yang relevan dengan anak muda.',
                'responsibilities' => "Menyusun dan menjadwalkan konten.\nMemantau respons audiens dan melaporkannya.\nIkut brainstorming ide kampanye.",
                'requirements' => "Mahasiswa aktif semua jurusan.\nAktif di media sosial dan paham tren.\nKomunikatif dan teliti.",
            ],
        ];
        $skills = [
            'Junior UI/UX Designer' => 'Figma, UI Design, UX Research',
            'Content Creator' => 'Copywriting, Canva, Video pendek',
            'Frontend Developer' => 'HTML, CSS, JavaScript',
            'Admin Marketplace' => 'Excel, Komunikasi, Teliti',
            'Graphic Designer' => 'Illustrator, Photoshop, Tipografi',
            'Social Media Specialist' => 'Instagram, TikTok, Analitik',
            'Video Editor' => 'Premiere Pro, CapCut, Storytelling',
            'Campus Brand Ambassador' => 'Public speaking, Jejaring, Event',
            'Web Developer Laravel' => 'Laravel, PHP, MySQL',
            'Copywriter' => 'Copywriting, SEO, Riset',
        ];

        foreach ($jobs as [$companyName, $city, $title, $type, $mode, $category, $min, $max, $daysAgo]) {
            $email = $companyName === 'Kreasi Studio' ? 'hr@kreasi.test' : str($companyName)->slug().'@studentgig.test';

            $company = User::firstWhere('email', $email)
                ?? User::factory()->perusahaan()->create(['name' => $companyName, 'email' => $email]);

            // Profil perusahaan dibuat konsisten dengan lowongannya (bidang & kota), supaya kartu "Tentang perusahaan" masuk akal.
            $company->perusahaanProfile()->updateOrCreate([], [
                'industry' => ['desain' => 'Desain & kreatif', 'teknologi' => 'Teknologi', 'marketing' => 'Pemasaran & media'][$category],
                'address' => 'Jl. Merdeka No. '.(10 + strlen($companyName)).', '.$city,
                'nib' => $company->perusahaanProfile?->nib ?? fake()->numerify('#############'),
                'phone' => $company->perusahaanProfile?->phone ?? fake()->numerify('08##########'),
                'logo_path' => $this->demoImage('logos/'.str($companyName)->slug().'.svg', 'logo-perusahaan/demo-'.str($companyName)->slug().'.svg'),
            ]);

            $detail = $title === 'Junior UI/UX Designer'
                ? [
                    'description' => 'Bantu kami menciptakan pengalaman digital yang mudah digunakan. Kamu akan berkolaborasi dengan tim produk untuk mengubah ide menjadi antarmuka yang bermakna.',
                    'responsibilities' => "Membuat wireframe dan high-fidelity UI di Figma.\nMenyusun komponen visual yang konsisten.\nMendukung riset dan pengujian pengalaman pengguna.",
                    'requirements' => "Mahasiswa aktif DKV, Informatika, atau bidang terkait.\nMenguasai dasar UI/UX dan memiliki portofolio.\nKomunikatif dan mampu bekerja secara mandiri.",
                ]
                : $details[$category];

            $job = JobPosting::firstOrNew(['user_id' => $company->id, 'title' => $title]);
            $job->fill($detail + [
                'type' => $type, 'work_mode' => $mode, 'category' => $category, 'location' => $city,
                'salary_min' => $min, 'salary_max' => $max, 'status' => 'dibuka',
                'skills' => $skills[$title],
                'hours_per_week' => $type === 'part-time' ? '15–20 jam / minggu' : null,
            ]);
            $job->created_at = now()->subDays($daysAgo);
            $job->save();
        }

        // Profil lengkap Kreasi Studio (Figma Profil Perusahaan 11:112). Logo dari gambar demo di atas.
        User::firstWhere('email', 'hr@kreasi.test')->perusahaanProfile()->update([
            'industry' => 'Desain & teknologi',
            'team_size' => '11-50',
            'address' => 'Jl. Kreatif No. 12, Jakarta Selatan, DKI Jakarta',
            'city' => 'Jakarta',
            'nib' => '1234567890123',
            'phone' => '+62 812 3456 7890',
            'contact_email' => 'hello@kreasistudio.id',
            'website' => 'https://kreasistudio.id',
            'description' => 'Kreasi Studio adalah studio desain dan teknologi yang membantu UMKM dan startup membangun produk digital. Kami senang bekerja dengan mahasiswa yang ingin belajar langsung lewat proyek nyata.',
        ]);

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

        // Pelamar lain untuk Junior UI/UX Designer di Kreasi Studio (Figma Kelola Pelamar 11:115):
        // [nama, email, prodi, universitas, semester, domisili, telepon, status, tanggal, keahlian]
        $kreasiJob = JobPosting::where('title', 'Junior UI/UX Designer')->whereHas('company', fn ($q) => $q->where('email', 'hr@kreasi.test'))->firstOrFail();
        $candidates = [
            ['Raka Pratama', 'raka@studentgig.test', 'Informatika', 'Universitas Indonesia', 5, 'Depok', '0813 2222 4545', 'baru', '2026-10-20', ['Figma', 'HTML & CSS']],
            ['Dina Maharani', 'dina@studentgig.test', 'Ilmu Komunikasi', 'Universitas Padjadjaran', 7, 'Bandung', '0812 7777 1212', 'shortlist', '2026-10-17', ['UX Writing', 'UX Research']],
            ['Farhan Akbar', 'farhan@studentgig.test', 'DKV', 'Universitas Telkom', 4, 'Bandung', '0857 3333 9090', 'baru', '2026-10-19', ['Illustrator', 'Figma']],
        ];
        foreach ($candidates as [$name, $email, $major, $university, $semester, $city, $phone, $status, $date, $skills]) {
            $student = User::firstWhere('email', $email) ?? User::factory()->mahasiswa()->create(['name' => $name, 'email' => $email]);
            $slug = strtok($email, '@');
            $student->mahasiswaProfile()->updateOrCreate([], [
                'phone' => $phone, 'major' => $major, 'university' => $university, 'semester' => $semester, 'city' => $city,
                'photo_path' => $this->demoImage("avatars/{$slug}.svg", "foto-profil/demo-{$slug}.svg"),
            ]);
            foreach ($skills as $skill) {
                $student->skills()->firstOrCreate(['name' => $skill]);
            }

            $application = $kreasiJob->applications()->firstOrNew(['user_id' => $student->id]);
            $application->status = $status;
            $application->created_at = $date;
            $application->save();
        }
    }

    /**
     * Salin gambar demo (SVG buatan sendiri, database/seeders/images) ke disk public dengan nama tetap,
     * jadi seeder bisa dijalankan ulang tanpa file ganda. Kalau file sumber tidak ada → null (tampil inisial).
     * SVG hanya dipakai untuk data demo; upload pengguna tetap dibatasi jpg/png/webp.
     */
    private function demoImage(string $source, string $target): ?string
    {
        $path = database_path('seeders/images/'.$source);
        if (! is_file($path)) {
            return null;
        }

        Storage::disk('public')->put($target, file_get_contents($path));

        return $target;
    }
}
