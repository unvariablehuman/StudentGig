<?php

namespace Tests\Feature;

use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class HalamanErrorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        config(['app.debug' => false]);

        Route::middleware('web')->get('/_tes-419', fn () => abort(419));
        Route::middleware('web')->get('/_tes-500', fn () => throw new \RuntimeException('rusak'));
    }

    public function test_404_untuk_tamu_mengarah_ke_beranda(): void
    {
        $this->get('/halaman-yang-tidak-ada')
            ->assertNotFound()
            ->assertSee('Halaman tidak ditemukan.')
            ->assertSee('Kembali ke Beranda')
            ->assertSee('href="'.url('/').'"', false);
    }

    public function test_403_untuk_hr_mengarah_ke_dashboard_perusahaan(): void
    {
        $hr = User::factory()->perusahaan()->create();
        $lain = JobPosting::factory()->create();

        $this->actingAs($hr)->get(route('perusahaan.lowongan.edit', $lain))
            ->assertForbidden()
            ->assertSee('Kamu tidak punya akses ke halaman ini.')
            ->assertSee('Kembali ke dashboard')
            ->assertSee('href="'.route('perusahaan.dashboard').'"', false)
            ->assertDontSee('This action is unauthorized');
    }

    public function test_404_untuk_mahasiswa_mengarah_ke_dashboard_mahasiswa(): void
    {
        $mahasiswa = User::factory()->mahasiswa()->create();

        $this->actingAs($mahasiswa)->get('/lowongan/999999')
            ->assertNotFound()
            ->assertSee('href="'.route('mahasiswa.dashboard').'"', false);
    }

    public function test_419_sesi_habis(): void
    {
        $this->get('/_tes-419')
            ->assertStatus(419)
            ->assertSee('Sesi kamu sudah habis.')
            ->assertSee('Masuk lagi');
    }

    public function test_500_tanpa_detail_teknis(): void
    {
        $this->get('/_tes-500')
            ->assertStatus(500)
            ->assertSee('Terjadi kesalahan di server kami.')
            ->assertSee('Kembali ke Beranda')
            ->assertDontSee('rusak');
    }
}
