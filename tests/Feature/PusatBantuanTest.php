<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PusatBantuanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_mahasiswa_dan_hr_bisa_membuka_pusat_bantuan(): void
    {
        foreach ([User::factory()->mahasiswa()->create(), User::factory()->perusahaan()->create()] as $user) {
            $this->actingAs($user)->get(route('bantuan'))
                ->assertOk()
                ->assertSee('Pusat bantuan')
                ->assertSeeInOrder([
                    'Bagaimana cara melamar lowongan?',
                    'Bagaimana cara membatalkan lamaran?',
                    'Bagaimana cara melengkapi profil?',
                    'Bagaimana cara membuat dan menutup lowongan?',
                    'Bagaimana cara mengubah status pelamar?',
                ])
                ->assertSee('aria-current="page"', false);

            // Hanya link "Pusat bantuan" di header yang aktif; tidak ada menu sidebar yang ikut aktif.
            $this->assertSame(1, substr_count($this->get(route('bantuan'))->getContent(), 'aria-current="page"'));
        }
    }

    public function test_tamu_diarahkan_ke_halaman_masuk(): void
    {
        $this->get(route('bantuan'))->assertRedirect(route('login'));
    }

    public function test_link_pusat_bantuan_di_header_dashboard(): void
    {
        $this->actingAs(User::factory()->perusahaan()->create())->get(route('perusahaan.dashboard'))
            ->assertSee('href="'.route('bantuan').'"', false)
            ->assertDontSee('href="#"', false);
    }

    public function test_kartu_sidebar_hr_mengarah_ke_buat_lowongan(): void
    {
        $this->actingAs(User::factory()->perusahaan()->create())->get(route('perusahaan.profil'))
            ->assertSeeInOrder(['Talenta muda, ide baru.', 'Buat lowongan'])
            ->assertSee('href="'.route('perusahaan.lowongan.create').'"', false)
            ->assertDontSee('Cari kandidat');
    }

    public function test_kartu_sidebar_mahasiswa_berganti_saat_profil_lengkap(): void
    {
        $jane = User::factory()->mahasiswa()->create();

        $this->actingAs($jane)->get(route('mahasiswa.lamaran'))
            ->assertSee('Langkah kecil, karier besar.')
            ->assertSee('href="'.route('mahasiswa.profil.edit').'"', false);

        $jane->mahasiswaProfile->update([
            'photo_path' => 'foto-profil/jane.jpg', 'university' => 'UNJ', 'major' => 'DKV', 'semester' => 6,
            'city' => 'Jakarta', 'bio' => 'Suka desain.', 'portfolio_url' => 'https://behance.net/janedoe',
        ]);
        $jane->skills()->create(['name' => 'Figma']);
        \App\Models\Experience::factory()->for($jane)->create();
        $this->assertSame(100, $jane->fresh()->profileCompleteness());

        $this->actingAs($jane->fresh())->get(route('mahasiswa.lamaran'))
            ->assertSee('Profilmu sudah lengkap.')
            ->assertSeeInOrder(['Profilmu sudah lengkap.', 'Cari lowongan'])
            ->assertDontSee('Langkah kecil, karier besar.');
    }

    public function test_tombol_pagination_nonaktif_tanpa_href(): void
    {
        $jane = User::factory()->mahasiswa()->create();
        Application::factory()->count(12)->for($jane, 'student')->create();

        $html = $this->actingAs($jane)->get(route('mahasiswa.lamaran'))->getContent();

        // Halaman 1: "Sebelumnya" nonaktif (button disabled), "Berikutnya" link aktif.
        $this->assertMatchesRegularExpression('/<button type="button" disabled[^>]*>\s*<svg[^>]*>.*?<\/svg>\s*Sebelumnya/s', $html);
        $this->assertStringContainsString('href="'.route('mahasiswa.lamaran', ['page' => 2]).'"', $html);
        $this->assertStringNotContainsString('href="#"', $html);
    }

    public function test_kartu_lowongan_selalu_punya_link_detail(): void
    {
        $job = JobPosting::factory()->create(['title' => 'Copywriter']);

        $this->actingAs(User::factory()->mahasiswa()->create())->get(route('lowongan.index'))
            ->assertSee('href="'.route('lowongan.show', $job).'"', false)
            ->assertDontSee('Halaman ini belum tersedia');
    }
}
