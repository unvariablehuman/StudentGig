<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DetailLowonganTest extends TestCase
{
    use RefreshDatabase;

    private User $jane;

    private JobPosting $job;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        $this->jane = User::factory()->mahasiswa()->create(['name' => 'Jane Doe']);
        $company = User::factory()->perusahaan()->create(['name' => 'Kreasi Studio', 'email' => 'hr@kreasi.test']);
        $company->perusahaanProfile->update(['phone' => '0812-3456-7890', 'nib' => '1234567890123', 'industry' => 'Desain & teknologi']);

        $this->job = JobPosting::factory()->for($company, 'company')->create([
            'title' => 'Junior UI/UX Designer',
            'type' => 'part-time',
            'location' => 'Jakarta',
            'salary_min' => 2_500_000,
            'salary_max' => 4_000_000,
            'hours_per_week' => '15–20 jam / minggu',
            'description' => 'Bantu kami menciptakan pengalaman digital yang mudah digunakan.',
            'responsibilities' => "Membuat wireframe di Figma.\nMenyusun komponen visual.",
            'requirements' => "Mahasiswa aktif DKV.\nMemiliki portofolio.",
            'skills' => 'Figma, UI Design, UX Research',
        ]);
    }

    public function test_detail_menampilkan_isi_lowongan_status_dan_info_perusahaan(): void
    {
        $this->actingAs($this->jane)->get(route('lowongan.show', $this->job))
            ->assertOk()
            ->assertSee('Junior UI/UX Designer')
            ->assertSee('Dibuka')
            ->assertSee('Rp2,5–4 juta')
            ->assertSee('per bulan · 15–20 jam / minggu')
            ->assertSee('Membuat wireframe di Figma.')
            ->assertSee('Memiliki portofolio.')
            ->assertSee('UX Research')
            ->assertSee('Tentang perusahaan')
            ->assertSee('Desain &amp; teknologi', false)
            ->assertSee('NIB 1234567890123')
            ->assertSee('Lihat profil perusahaan')
            ->assertSee('Lamar sekarang');
    }

    public function test_tombol_hubungi_mengarah_ke_whatsapp_dan_email_perusahaan(): void
    {
        $this->actingAs($this->jane)->get(route('lowongan.show', $this->job))
            ->assertSee('href="https://wa.me/6281234567890?text=', false)
            ->assertSee('href="mailto:hr@kreasi.test?subject=', false);
    }

    public function test_melamar_membuat_lamaran_baru(): void
    {
        $this->actingAs($this->jane)->post(route('lowongan.lamar', $this->job))
            ->assertRedirect(route('lowongan.show', $this->job))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('applications', [
            'job_posting_id' => $this->job->id, 'user_id' => $this->jane->id, 'status' => 'baru',
        ]);

        $this->get(route('lowongan.show', $this->job))
            ->assertSee('Lamaran terkirim.')
            ->assertSee('Kamu sudah melamar')
            ->assertSee('Terkirim')
            ->assertDontSee('Lamar sekarang');
    }

    public function test_tidak_bisa_melamar_dua_kali(): void
    {
        Application::factory()->for($this->jane, 'student')->for($this->job)->create();

        $this->actingAs($this->jane)->post(route('lowongan.lamar', $this->job))
            ->assertSessionHasErrors(['lowongan' => 'Kamu sudah melamar lowongan ini.']);

        $this->assertDatabaseCount('applications', 1);
    }

    public function test_lowongan_ditutup_tampil_tapi_tidak_bisa_dilamar(): void
    {
        $this->job->update(['status' => 'ditutup']);

        $this->actingAs($this->jane)->get(route('lowongan.show', $this->job))
            ->assertOk()
            ->assertSee('Ditutup')
            ->assertSee('Lowongan ini sudah ditutup.')
            ->assertDontSee('Lamar sekarang');

        $this->post(route('lowongan.lamar', $this->job))
            ->assertSessionHasErrors(['lowongan' => 'Lowongan ini sudah ditutup dan tidak menerima lamaran baru.']);
        $this->assertDatabaseCount('applications', 0);
    }

    public function test_hanya_mahasiswa_yang_bisa_membuka_dan_melamar(): void
    {
        $this->get(route('lowongan.show', $this->job))->assertRedirect(route('login'));

        $hr = User::factory()->perusahaan()->create();
        $this->actingAs($hr)->post(route('lowongan.lamar', $this->job))->assertRedirect(route('perusahaan.dashboard'));
        $this->assertDatabaseCount('applications', 0);
    }

    public function test_kartu_di_cari_lowongan_dan_dashboard_mengarah_ke_detail(): void
    {
        Application::factory()->for($this->jane, 'student')->for($this->job)->create();
        $url = route('lowongan.show', $this->job);

        $this->actingAs($this->jane)->get('/lowongan')->assertSee('href="'.$url.'"', false);
        $this->get('/mahasiswa/dashboard')->assertSee('href="'.$url.'"', false);
    }
}
