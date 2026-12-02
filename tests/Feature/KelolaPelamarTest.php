<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KelolaPelamarTest extends TestCase
{
    use RefreshDatabase;

    private User $hr;

    private JobPosting $job;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->hr = User::factory()->perusahaan()->create(['name' => 'Kreasi Studio']);
        $this->job = JobPosting::factory()->for($this->hr, 'company')->create(['title' => 'Junior UI/UX Designer']);
    }

    private function applicant(string $name, string $status = 'baru', ?JobPosting $job = null): Application
    {
        $student = User::factory()->mahasiswa()->create(['name' => $name]);
        $student->mahasiswaProfile->update(['major' => 'DKV', 'university' => 'Universitas Negeri Jakarta', 'phone' => '0812 3456 7890']);

        return Application::factory()->for($student, 'student')->for($job ?? $this->job)->create(['status' => $status]);
    }

    // ---------- Daftar pelamar ----------

    public function test_daftar_hanya_pelamar_ke_lowongan_sendiri_dengan_tab_status(): void
    {
        $this->applicant('Jane Doe', 'ditinjau');
        $this->applicant('Raka Pratama');
        $this->applicant('Pelamar Perusahaan Lain', 'baru', JobPosting::factory()->create());

        $this->actingAs($this->hr)->get(route('perusahaan.pelamar.index'))
            ->assertOk()
            ->assertSee('Jane Doe')
            ->assertSee('DKV · Universitas Negeri Jakarta')
            ->assertSee('Junior UI/UX Designer')
            ->assertSee('Dikirim')
            ->assertSee('Raka Pratama')
            ->assertDontSee('Pelamar Perusahaan Lain')
            ->assertSeeInOrder(['Semua', '2', 'Baru', '1', 'Ditinjau', '1', 'Shortlist', '0', 'Wawancara', '0', 'Diterima', '0', 'Tidak lanjut', '0']);

        $this->get(route('perusahaan.pelamar.index', ['status' => 'ditinjau']))
            ->assertSee('Jane Doe')->assertDontSee('Raka Pratama');
    }

    public function test_filter_per_lowongan_dan_cari_nama(): void
    {
        $copywriter = JobPosting::factory()->for($this->hr, 'company')->create(['title' => 'Copywriter']);
        $this->applicant('Jane Doe');
        $this->applicant('Dina Maharani', 'baru', $copywriter);

        $this->actingAs($this->hr)->get(route('perusahaan.pelamar.index', ['lowongan' => $copywriter->id]))
            ->assertSee('Dina Maharani')->assertDontSee('Jane Doe');

        $this->get(route('perusahaan.pelamar.index', ['q' => 'jane']))
            ->assertSee('Jane Doe')->assertDontSee('Dina Maharani');
    }

    public function test_filter_lowongan_perusahaan_lain_ditolak_validasi(): void
    {
        $lain = JobPosting::factory()->create();

        $this->actingAs($this->hr)->get(route('perusahaan.pelamar.index', ['lowongan' => $lain->id]))
            ->assertSessionHasErrors('lowongan');
    }

    public function test_empty_state(): void
    {
        $this->actingAs($this->hr)->get(route('perusahaan.pelamar.index'))
            ->assertSee('Belum ada pelamar');

        $this->applicant('Jane Doe');
        $this->get(route('perusahaan.pelamar.index', ['status' => 'diterima']))
            ->assertSee('Tidak ada pelamar yang cocok');
    }

    public function test_pagination_lebih_dari_sepuluh(): void
    {
        Application::factory()->count(12)->for($this->job)->create();

        $this->actingAs($this->hr)->get(route('perusahaan.pelamar.index'))->assertSee('Halaman 1 dari 2');
    }

    // ---------- Ubah status ----------

    public function test_ubah_status_langsung_terlihat_di_sisi_mahasiswa(): void
    {
        $application = $this->applicant('Jane Doe');

        $this->actingAs($this->hr)
            ->from(route('perusahaan.pelamar.index'))
            ->patch(route('perusahaan.pelamar.status', $application), ['status' => 'shortlist'])
            ->assertRedirect(route('perusahaan.pelamar.index'))
            ->assertSessionHas('status', 'Status diperbarui: Jane Doe sekarang berstatus Shortlist.');
        $this->assertSame('shortlist', $application->fresh()->status);

        $this->actingAs($application->student)->get(route('mahasiswa.lamaran', ['status' => 'shortlist']))
            ->assertSee('Junior UI/UX Designer');

        $this->actingAs($this->hr)->patch(route('perusahaan.pelamar.status', $application), ['status' => 'diterima']);
        $this->actingAs($application->student)->get(route('mahasiswa.dashboard'))
            ->assertSeeInOrder(['Diterima', '1', 'Selamat, kamu diterima!']);
    }

    public function test_flash_status_diperbarui_tampil_setelah_ubah_status(): void
    {
        $application = $this->applicant('Raka Pratama');

        $this->actingAs($this->hr)
            ->from(route('perusahaan.pelamar.index'))
            ->followingRedirects()
            ->patch(route('perusahaan.pelamar.status', $application), ['status' => 'ditinjau'])
            ->assertSee('Status diperbarui: Raka Pratama sekarang berstatus Ditinjau.');
    }

    public function test_status_akhir_minta_konfirmasi_status_lain_langsung_tersimpan(): void
    {
        $application = $this->applicant('Raka Pratama');
        $diterima = e(json_encode(['diterima' => 'Ubah status Raka Pratama menjadi Diterima? Mahasiswa akan melihat perubahan ini.', 'tidak_lanjut' => 'Ubah status Raka Pratama menjadi Tidak lanjut? Mahasiswa akan melihat perubahan ini.']));

        // Daftar pelamar: form per baris membawa pesan konfirmasi hanya untuk Diterima & Tidak lanjut.
        $this->actingAs($this->hr)->get(route('perusahaan.pelamar.index'))
            ->assertSee('data-confirm-field="status"', false)
            ->assertSee('data-confirm-values="'.$diterima.'"', false)
            ->assertDontSee('menjadi Shortlist?')
            ->assertDontSee('menjadi Ditinjau?');

        // Profil pelamar memakai konfirmasi yang sama.
        $this->get(route('perusahaan.pelamar.show', $application))
            ->assertSee('data-confirm-values="'.$diterima.'"', false);

        // Status yang sudah berlaku tidak perlu dikonfirmasi lagi.
        $application->update(['status' => 'diterima']);
        $this->get(route('perusahaan.pelamar.show', $application))
            ->assertDontSee('menjadi Diterima?')
            ->assertSee('menjadi Tidak lanjut?');
    }

    public function test_tanpa_javascript_ada_select_biasa_dan_tombol_simpan(): void
    {
        $application = $this->applicant('Raka Pratama');

        $html = $this->actingAs($this->hr)->get(route('perusahaan.pelamar.index'))->getContent();

        // Dropdown custom ditandai data-js-only (disembunyikan lewat noscript di layout).
        $this->assertStringContainsString('<noscript><style>[data-js-only] { display: none !important; }</style></noscript>', $html);
        $this->assertMatchesRegularExpression('/data-dropdown data-js-only/', $html);

        // Fallback: select bernama status (setelah input hidden) + tombol Simpan, keduanya di dalam noscript.
        $select = '<select
        id="dropdown-status-'.$application->id.'-native"
        name="status"';
        $this->assertStringContainsString($select, str_replace("
", "
", $html));
        $this->assertLessThan(strpos($html, 'dropdown-status-'.$application->id.'-native'), strpos($html, '<input type="hidden" name="status"'));
        $this->assertMatchesRegularExpression('/<noscript><button type="submit"[^>]*>\s*Simpan\s*<\/button>\s*<\/noscript>/', $html);

        // Form tetap terkirim lewat PATCH biasa (yang dikirim select tanpa JS).
        $this->patch(route('perusahaan.pelamar.status', $application), ['status' => 'wawancara'])->assertSessionHasNoErrors();
        $this->assertSame('wawancara', $application->fresh()->status);
    }

    public function test_label_status_berbeda_per_sisi(): void
    {
        $application = $this->applicant('Jane Doe');

        $this->actingAs($this->hr)->get(route('perusahaan.pelamar.show', $application))->assertSee('Baru');
        $this->actingAs($application->student)->get(route('mahasiswa.lamaran'))->assertSee('Terkirim');

        $application->update(['status' => 'tidak_lanjut']);
        $this->get(route('mahasiswa.lamaran'))->assertSee('Tidak lanjut');
    }

    public function test_validasi_status_berbahasa_indonesia(): void
    {
        $application = $this->applicant('Jane Doe', 'ditinjau');

        $this->actingAs($this->hr)->patch(route('perusahaan.pelamar.status', $application), ['status' => 'lulus'])
            ->assertSessionHasErrors(['status' => 'Status lamaran yang dipilih tidak valid.']);
        $this->patch(route('perusahaan.pelamar.status', $application), ['status' => ''])
            ->assertSessionHasErrors(['status' => 'Pilih status lamaran.']);

        $this->assertSame('ditinjau', $application->fresh()->status);
    }

    // ---------- Profil pelamar ----------

    public function test_profil_pelamar_menampilkan_profil_lamaran_dan_kontak(): void
    {
        $application = $this->applicant('Jane Doe', 'wawancara');
        $application->student->skills()->create(['name' => 'Figma']);

        $this->actingAs($this->hr)->get(route('perusahaan.pelamar.show', $application))
            ->assertOk()
            ->assertSee('Profil pelamar')
            ->assertSee('Jane Doe')
            ->assertSee('Melamar untuk')
            ->assertSee('Junior UI/UX Designer')
            ->assertSee('Wawancara')
            ->assertSee('Figma')
            ->assertSee('https://wa.me/6281234567890', false)
            ->assertSee('mailto:'.$application->student->email, false)
            ->assertSee('action="'.route('perusahaan.pelamar.status', $application).'"', false);
    }

    // ---------- Otorisasi & privasi ----------

    public function test_hr_lain_tidak_bisa_melihat_atau_mengubah_lamaran(): void
    {
        $application = $this->applicant('Jane Doe');
        $hrLain = User::factory()->perusahaan()->create();

        $this->actingAs($hrLain)->get(route('perusahaan.pelamar.show', $application))->assertForbidden();
        $this->patch(route('perusahaan.pelamar.status', $application), ['status' => 'diterima'])->assertForbidden();
        $this->get(route('perusahaan.pelamar.index'))->assertDontSee('Jane Doe');
        $this->get('/perusahaan/pelamar/999999')->assertNotFound();

        $this->assertSame('baru', $application->fresh()->status);
    }

    public function test_mahasiswa_tidak_bisa_akses_route_pelamar(): void
    {
        $application = $this->applicant('Jane Doe');

        $this->actingAs($application->student)->get(route('perusahaan.pelamar.index'))->assertRedirect(route('mahasiswa.dashboard'));
        $this->get(route('perusahaan.pelamar.show', $application))->assertRedirect(route('mahasiswa.dashboard'));
        $this->patch(route('perusahaan.pelamar.status', $application), ['status' => 'diterima'])->assertRedirect(route('mahasiswa.dashboard'));

        $this->assertSame('baru', $application->fresh()->status);
    }

    public function test_tombol_lihat_pelamar_aktif_dengan_filter_lowongan(): void
    {
        $url = route('perusahaan.pelamar.index', ['lowongan' => $this->job->id]);

        $this->actingAs($this->hr)->get(route('perusahaan.lowongan.index'))->assertSee('href="'.$url.'"', false);
        $this->get(route('perusahaan.lowongan.show', $this->job))->assertSee('href="'.$url.'"', false);
        $this->get(route('perusahaan.dashboard'))->assertSee('href="'.route('perusahaan.pelamar.index').'"', false);
    }
}
