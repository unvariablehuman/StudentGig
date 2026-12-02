<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LamaranSayaTest extends TestCase
{
    use RefreshDatabase;

    private User $jane;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->jane = User::factory()->mahasiswa()->create(['name' => 'Jane Doe']);
    }

    private function apply(string $status, string $title = 'Lowongan', ?string $date = null): Application
    {
        $job = JobPosting::factory()->create(['title' => $title]);

        $application = Application::factory()->for($this->jane, 'student')->for($job)->create(['status' => $status]);
        if ($date) {
            $application->forceFill(['created_at' => $date])->save();
        }

        return $application;
    }

    public function test_daftar_lamaran_dengan_link_status_tanggal_dan_jumlah_tab(): void
    {
        $application = $this->apply('ditinjau', 'Junior UI/UX Designer', '2026-10-18');
        $this->apply('baru', 'Content Creator');
        $this->apply('baru', 'Copywriter');
        Application::factory()->count(2)->create(); // milik mahasiswa lain

        $this->actingAs($this->jane)->get(route('mahasiswa.lamaran'))
            ->assertOk()
            ->assertSee('Lamaran saya')
            ->assertSee('href="'.route('lowongan.show', $application->jobPosting).'"', false)
            ->assertSee('Junior UI/UX Designer')
            ->assertSee('18 Okt 2026')
            ->assertSee('Ditinjau')
            ->assertSeeInOrder(['Semua', '3', 'Terkirim', '2', 'Ditinjau', '1', 'Shortlist', '0', 'Wawancara', '0', 'Diterima', '0', 'Tidak lanjut', '0']);
    }

    public function test_filter_tab_status(): void
    {
        $this->apply('wawancara', 'Video Editor');
        $this->apply('baru', 'Copywriter');

        $this->actingAs($this->jane)->get(route('mahasiswa.lamaran', ['status' => 'wawancara']))
            ->assertSee('Video Editor')
            ->assertDontSee('Copywriter')
            ->assertSee('aria-current="page"', false);

        $this->get(route('mahasiswa.lamaran', ['status' => 'shortlist']))
            ->assertSee('Belum ada lamaran berstatus Shortlist');

        $this->get(route('mahasiswa.lamaran', ['status' => 'ngawur']))->assertSessionHasErrors('status');
    }

    public function test_batalkan_lamaran_terkirim_milik_sendiri(): void
    {
        $application = $this->apply('baru', 'Copywriter');

        $this->actingAs($this->jane)->get(route('mahasiswa.lamaran'))
            ->assertSee('data-confirm="Batalkan lamaran untuk Copywriter?', false);

        $this->from(route('mahasiswa.lamaran'))
            ->delete(route('mahasiswa.lamaran.destroy', $application->id))
            ->assertRedirect(route('mahasiswa.lamaran'))
            ->assertSessionHas('status', 'Lamaran untuk Copywriter dibatalkan.');

        $this->assertDatabaseMissing('applications', ['id' => $application->id]);
    }

    public function test_lamaran_yang_sudah_diproses_tidak_bisa_dibatalkan(): void
    {
        $application = $this->apply('ditinjau', 'Copywriter');

        $this->actingAs($this->jane)->get(route('mahasiswa.lamaran'))->assertDontSee('Batalkan');

        $this->delete(route('mahasiswa.lamaran.destroy', $application->id))
            ->assertSessionHasErrors(['lamaran' => 'Lamaran yang sudah diproses perusahaan tidak bisa dibatalkan.']);
        $this->assertDatabaseHas('applications', ['id' => $application->id]);
    }

    public function test_lamaran_orang_lain_404(): void
    {
        $other = Application::factory()->create(['status' => 'baru']);

        $this->actingAs($this->jane)->delete(route('mahasiswa.lamaran.destroy', $other->id))->assertNotFound();
        $this->assertDatabaseHas('applications', ['id' => $other->id]);
    }

    public function test_empty_state_dan_tombol_cari_lowongan(): void
    {
        $this->actingAs($this->jane)->get(route('mahasiswa.lamaran'))
            ->assertSee('Belum ada lamaran')
            ->assertSee('href="'.route('lowongan.index').'"', false);
    }

    public function test_pagination_lebih_dari_sepuluh(): void
    {
        foreach (range(1, 12) as $i) {
            $this->apply('baru', "Lowongan {$i}", now()->subDays($i)->toDateTimeString());
        }

        $this->actingAs($this->jane)->get(route('mahasiswa.lamaran'))
            ->assertSee('Halaman 1 dari 2')
            ->assertSee('Lowongan 1')
            ->assertDontSee('Lowongan 12<', false);

        $this->get(route('mahasiswa.lamaran', ['page' => 2]))->assertSee('Lowongan 12');
    }

    public function test_dashboard_dan_sidebar_mengarah_ke_lamaran_saya(): void
    {
        $this->apply('baru', 'Copywriter');
        $url = route('mahasiswa.lamaran');

        $this->actingAs($this->jane)->get(route('mahasiswa.dashboard'))
            ->assertSee('Lihat semua lamaran')
            ->assertSee('href="'.$url.'"', false);
    }

    public function test_hanya_mahasiswa(): void
    {
        $this->get(route('mahasiswa.lamaran'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->perusahaan()->create())->get(route('mahasiswa.lamaran'))
            ->assertRedirect(route('perusahaan.dashboard'));
    }
}
