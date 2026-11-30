<?php

namespace Tests\Feature;

use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CariLowonganTest extends TestCase
{
    use RefreshDatabase;

    private User $mahasiswa;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->mahasiswa = User::factory()->mahasiswa()->create(['name' => 'Jane Doe']);
    }

    private function job(array $attributes, string $company = 'Kreasi Studio'): JobPosting
    {
        $owner = User::firstWhere('name', $company) ?? User::factory()->perusahaan()->create(['name' => $company]);

        return JobPosting::factory()->for($owner, 'company')->create($attributes);
    }

    public function test_menampilkan_lowongan_dibuka_dengan_format_figma(): void
    {
        $this->job(['title' => 'Junior UI/UX Designer', 'type' => 'part-time', 'work_mode' => 'remote', 'location' => 'Jakarta', 'salary_min' => 2_500_000, 'salary_max' => 4_000_000]);
        $this->job(['title' => 'Video Editor', 'type' => 'freelance', 'salary_min' => 750_000, 'salary_max' => 1_500_000], 'Frame Creative');
        $this->job(['title' => 'Lowongan Tutup', 'status' => 'ditutup']);

        $this->actingAs($this->mahasiswa)->get('/lowongan')
            ->assertOk()
            ->assertSee('2 peluang untuk kamu')
            ->assertSee('Junior UI/UX Designer')
            ->assertSee('Jakarta · Remote')
            ->assertSee('Rp2,5–4 juta / bulan')
            ->assertSee('Rp750 ribu–1,5 juta / proyek')
            ->assertDontSee('Lowongan Tutup');
    }

    public function test_filter_tipe_sistem_bidang_dan_kata_kunci(): void
    {
        $this->job(['title' => 'Frontend Developer', 'type' => 'freelance', 'work_mode' => 'remote', 'category' => 'teknologi'], 'Orbit Digital');
        $this->job(['title' => 'Content Creator', 'type' => 'part-time', 'work_mode' => 'hybrid', 'category' => 'marketing'], 'Ruang Kreatif');
        $this->job(['title' => 'Graphic Designer', 'type' => 'freelance', 'work_mode' => 'remote', 'category' => 'desain'], 'Pixel House');

        $this->actingAs($this->mahasiswa)->get('/lowongan?tipe[]=freelance')
            ->assertSee('2 peluang untuk kamu')->assertDontSee('Content Creator');

        $this->get('/lowongan?tipe[]=freelance&bidang[]=teknologi')
            ->assertSee('1 peluang untuk kamu')->assertSee('Frontend Developer');

        $this->get('/lowongan?sistem[]=hybrid')
            ->assertSee('Content Creator')->assertDontSee('Graphic Designer');

        // Kata kunci cocok dengan nama perusahaan.
        $this->get('/lowongan?q=pixel')
            ->assertSee('Graphic Designer')->assertDontSee('Frontend Developer');
    }

    public function test_filter_lokasi_dan_checkbox_tetap_tercentang(): void
    {
        $this->job(['title' => 'Admin Marketplace', 'location' => 'Jakarta', 'type' => 'part-time']);
        $this->job(['title' => 'Copywriter', 'location' => 'Semarang', 'type' => 'part-time']);

        $this->actingAs($this->mahasiswa)->get('/lowongan?lokasi=Semarang&tipe[]=part-time')
            ->assertSee('Copywriter')
            ->assertDontSee('Admin Marketplace')
            ->assertSee('value="part-time" checked', false)
            ->assertSee('Hapus semua filter')
            // Dropdown custom: nilai terpilih ada di input hidden & opsi bertanda aria-selected.
            ->assertSee('<input type="hidden" name="lokasi" value="Semarang"', false)
            ->assertSee('role="combobox"', false)
            ->assertSee('aria-selected="true"', false);
    }

    public function test_nilai_filter_tidak_valid_ditolak_validasi(): void
    {
        $this->actingAs($this->mahasiswa)->get('/lowongan?tipe[]=magang')
            ->assertSessionHasErrors('tipe.0');
    }

    public function test_tidak_ada_hasil_menampilkan_empty_state(): void
    {
        $this->actingAs($this->mahasiswa)->get('/lowongan?q=astronot')
            ->assertOk()
            ->assertSee('0 peluang untuk kamu')
            ->assertSee('Belum ada lowongan yang cocok');
    }

    public function test_hanya_mahasiswa_yang_bisa_membuka_cari_lowongan(): void
    {
        $this->get('/lowongan')->assertRedirect(route('login'));

        $hr = User::factory()->perusahaan()->create();
        $this->actingAs($hr)->get('/lowongan')->assertRedirect(route('perusahaan.dashboard'));
    }

    public function test_menu_dan_tombol_dashboard_kini_mengarah_ke_cari_lowongan(): void
    {
        $this->actingAs($this->mahasiswa)->get('/mahasiswa/dashboard')
            ->assertSee('href="'.route('lowongan.index').'"', false);
    }
}
