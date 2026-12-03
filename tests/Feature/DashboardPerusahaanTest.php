<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardPerusahaanTest extends TestCase
{
    use RefreshDatabase;

    private User $hr;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->hr = User::factory()->perusahaan()->create(['name' => 'Kreasi Studio']);
    }

    public function test_statistik_dari_data_perusahaan_sendiri(): void
    {
        $uiux = JobPosting::factory()->for($this->hr, 'company')->create(['title' => 'Junior UI/UX Designer', 'type' => 'part-time']);
        JobPosting::factory()->for($this->hr, 'company')->create(['title' => 'Copywriter', 'type' => 'part-time']);
        JobPosting::factory()->for($this->hr, 'company')->create(['title' => 'Ilustrator Lepas', 'type' => 'freelance']);
        JobPosting::factory()->for($this->hr, 'company')->ditutup()->create(['title' => 'Video Editor']);

        Application::factory()->count(2)->for($uiux)->create(['status' => 'baru']);
        Application::factory()->for($uiux)->create(['status' => 'wawancara']);
        Application::factory()->for($uiux)->create(['status' => 'ditinjau', 'created_at' => now()->subDays(20)]);
        Application::factory()->count(5)->create(['status' => 'baru']); // perusahaan lain, tidak terhitung

        $this->actingAs($this->hr)->get(route('perusahaan.dashboard'))
            ->assertOk()
            ->assertSee('Selamat datang, Kreasi Studio.')
            ->assertSee('href="'.route('perusahaan.lowongan.create').'"', false)
            ->assertSeeInOrder([
                'Lowongan dibuka', '3', '2 part-time · 1 freelance',
                'Total pelamar', '4', '+3 minggu ini',
                'Pelamar baru', '2',
                'Wawancara', '1',
            ]);
    }

    public function test_pelamar_terbaru_maksimal_lima_dengan_link_lihat_semua(): void
    {
        $job = JobPosting::factory()->for($this->hr, 'company')->create(['title' => 'Junior UI/UX Designer']);
        foreach (range(1, 6) as $day) {
            $student = User::factory()->mahasiswa()->create(['name' => "Pelamar {$day}"]);
            Application::factory()->for($student, 'student')->for($job)->create(['status' => 'baru', 'created_at' => now()->subDays($day)]);
        }

        $response = $this->actingAs($this->hr)->get(route('perusahaan.dashboard'))
            ->assertSee('Pelamar terbaru')
            ->assertSeeInOrder(['Pelamar 1', 'Pelamar 2', 'Pelamar 5'])
            ->assertDontSee('Pelamar 6')
            ->assertSee('Lihat semua pelamar')
            ->assertSee('href="'.route('perusahaan.pelamar.index').'"', false);

        $first = Application::whereHas('student', fn ($q) => $q->where('name', 'Pelamar 1'))->first();
        $response->assertSee('href="'.route('perusahaan.pelamar.show', $first).'"', false);
    }

    public function test_lowongan_aktif_dengan_jumlah_pelamar(): void
    {
        $job = JobPosting::factory()->for($this->hr, 'company')->create(['title' => 'Junior UI/UX Designer']);
        Application::factory()->count(3)->for($job)->create();
        JobPosting::factory()->for($this->hr, 'company')->ditutup()->create(['title' => 'Video Editor']);

        $this->actingAs($this->hr)->get(route('perusahaan.dashboard'))
            ->assertSee('Lowongan aktif')
            ->assertSee('Junior UI/UX Designer')
            ->assertSee('3 pelamar')
            ->assertDontSee('Video Editor')
            ->assertSee('href="'.route('perusahaan.pelamar.index', ['lowongan' => $job->id]).'"', false)
            ->assertSee('href="'.route('perusahaan.lowongan.index').'"', false);
    }

    public function test_punya_lowongan_tapi_belum_ada_pelamar_dan_semua_ditutup(): void
    {
        JobPosting::factory()->for($this->hr, 'company')->ditutup()->create();

        $this->actingAs($this->hr)->get(route('perusahaan.dashboard'))
            // Catatan kartu statistik, empty state Pelamar terbaru, lalu empty state Lowongan aktif.
            ->assertSeeInOrder(['Lowongan dibuka', '0', 'Belum ada lowongan dibuka', 'Belum ada pelamar', 'Lowongan aktif', 'Belum ada lowongan dibuka']);
    }

    public function test_perusahaan_baru_melihat_dua_langkah_awal(): void
    {
        $this->actingAs($this->hr)->get(route('perusahaan.dashboard'))
            ->assertOk()
            ->assertSee('Mulai merekrut dalam dua langkah.')
            ->assertSeeInOrder(['Langkah 1', 'Lengkapi profil perusahaan', 'Lengkapi profil', 'Langkah 2', 'Buat lowongan pertama'])
            ->assertSee('href="'.route('perusahaan.profil.edit').'"', false)
            ->assertSee('href="'.route('perusahaan.lowongan.create').'"', false)
            ->assertDontSee('Total pelamar');
    }

    public function test_langkah_profil_ditandai_selesai_kalau_profil_lengkap(): void
    {
        $this->hr->perusahaanProfile->update(['description' => 'Studio desain.', 'city' => 'Jakarta', 'team_size' => '11-50']);

        $this->actingAs($this->hr)->get(route('perusahaan.dashboard'))
            ->assertSee('Profil sudah lengkap')
            ->assertDontSee('href="'.route('perusahaan.profil.edit').'"', false);
    }

    public function test_hanya_perusahaan(): void
    {
        $mahasiswa = User::factory()->mahasiswa()->create();

        $this->actingAs($mahasiswa)->get(route('perusahaan.dashboard'))->assertRedirect(route('mahasiswa.dashboard'));
    }
}
