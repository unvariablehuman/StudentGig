<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MahasiswaDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_dashboard_menampilkan_statistik_dan_lamaran_dari_database(): void
    {
        $jane = User::factory()->mahasiswa()->create(['name' => 'Jane Doe']);
        // Profil lengkap (10/10): foto, telepon, universitas, prodi, semester, domisili, bio, portofolio, keahlian, pengalaman.
        $jane->mahasiswaProfile->update([
            'photo_path' => 'foto-profil/jane.jpg', 'university' => 'UNJ', 'major' => 'DKV', 'semester' => 6,
            'city' => 'Jakarta', 'bio' => 'Suka desain.', 'portfolio_url' => 'https://behance.net/janedoe',
        ]);
        $jane->skills()->create(['name' => 'Figma']);
        \App\Models\Experience::factory()->for($jane)->create();
        $company = User::factory()->perusahaan()->create(['name' => 'Kreasi Studio']);
        $job = JobPosting::factory()->for($company, 'company')->create(['title' => 'Junior UI/UX Designer']);

        Application::factory()->for($jane, 'student')->for($job)->create(['status' => 'wawancara']);
        Application::factory()->for($jane, 'student')->count(2)->create(['status' => 'ditinjau']);
        Application::factory()->for($jane, 'student')->create(['status' => 'baru']);
        Application::factory()->for($jane, 'student')->create(['status' => 'shortlist']);
        Application::factory()->for($jane, 'student')->create(['status' => 'diterima']);
        Application::factory()->count(3)->create(); // milik mahasiswa lain, tidak boleh terhitung

        $this->actingAs($jane)->get('/mahasiswa/dashboard')
            ->assertOk()
            ->assertSee('Halo, Jane!')
            ->assertDontSee('👋')
            ->assertSeeInOrder(['Lamaran terkirim', '6', 'Dalam proses', '3', 'Wawancara', '1', 'Diterima', '1', 'Selamat, kamu diterima!'])
            ->assertSee('Junior UI/UX Designer')
            ->assertSee('Kreasi Studio')
            ->assertSee('Terkirim')
            ->assertDontSee('Lowongan disimpan')
            ->assertSee('Profilmu sudah lengkap.')
            ->assertSee('Lihat profil')
            ->assertSee('href="'.route('mahasiswa.profil').'"', false)
            ->assertDontSee('role="progressbar"', false)
            ->assertSee('Lihat semua lamaran')
            // Tidak ada area scroll / tinggi tetap di dalam kartu lamaran (dulu: md:max-h-53.5 md:overflow-y-auto).
            ->assertDontSee('md:overflow-y-auto', false)
            ->assertDontSee('md:max-h-', false);
    }

    public function test_profil_belum_lengkap_menampilkan_progress_dan_lengkapi_profil(): void
    {
        $jane = User::factory()->mahasiswa()->create(); // hanya telepon terisi → 1 dari 10 = 10%

        $this->actingAs($jane)->get('/mahasiswa/dashboard')
            ->assertOk()
            ->assertSee('Profilmu sudah 10% lengkap.')
            ->assertSee('aria-valuenow="10"', false)
            ->assertSee('Lengkapi profil')
            ->assertSee('href="'.route('mahasiswa.profil.edit').'"', false);
    }

    public function test_dashboard_tanpa_lamaran_menampilkan_empty_state(): void
    {
        $jane = User::factory()->mahasiswa()->create();

        $this->actingAs($jane)->get('/mahasiswa/dashboard')
            ->assertOk()
            ->assertSee('Belum ada lamaran')
            ->assertSee('Belum ada lamaran minggu ini');
    }

    public function test_hanya_lima_lamaran_terbaru_yang_tampil(): void
    {
        $jane = User::factory()->mahasiswa()->create();
        $old = JobPosting::factory()->create(['title' => 'Lowongan Paling Lama']);
        Application::factory()->for($jane, 'student')->for($old)->create(['created_at' => now()->subMonth()]);
        Application::factory()->for($jane, 'student')->count(5)->create();

        $this->actingAs($jane)->get('/mahasiswa/dashboard')->assertDontSee('Lowongan Paling Lama');
    }
}
