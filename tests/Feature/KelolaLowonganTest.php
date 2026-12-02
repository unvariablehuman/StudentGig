<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KelolaLowonganTest extends TestCase
{
    use RefreshDatabase;

    private User $hr;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->hr = User::factory()->perusahaan()->create(['name' => 'Kreasi Studio']);
    }

    private function data(array $override = []): array
    {
        return array_merge([
            'title' => 'Junior UI/UX Designer',
            'type' => 'part-time',
            'work_mode' => 'remote',
            'category' => 'desain',
            'location' => 'Jakarta',
            'salary_min' => 2500000,
            'salary_max' => 4000000,
            'salary_period' => 'bulan',
            'hours_per_week' => '15–20 jam / minggu',
            'description' => 'Bantu kami membuat pengalaman digital yang mudah digunakan.',
            'responsibilities' => "Membuat wireframe di Figma.\nMenyusun komponen visual.",
            'requirements' => "Mahasiswa aktif DKV.\nMemiliki portofolio.",
            'skills' => 'Figma, UI Design',
            'status' => 'dibuka',
        ], $override);
    }

    // ---------- Kelola lowongan ----------

    public function test_daftar_hanya_lowongan_sendiri_dengan_jumlah_pelamar_dan_tab(): void
    {
        $open = JobPosting::factory()->for($this->hr, 'company')->create(['title' => 'Copywriter']);
        Application::factory()->count(3)->for($open)->create();
        JobPosting::factory()->for($this->hr, 'company')->ditutup()->create(['title' => 'Video Editor']);
        JobPosting::factory()->create(['title' => 'Lowongan Perusahaan Lain']);

        $this->actingAs($this->hr)->get(route('perusahaan.lowongan.index'))
            ->assertOk()
            ->assertSee('Copywriter')
            ->assertSee('Video Editor')
            ->assertDontSee('Lowongan Perusahaan Lain')
            ->assertSee('3 pelamar')
            ->assertSeeInOrder(['Semua', '2', 'Dibuka', '1', 'Ditutup', '1']);

        $this->get(route('perusahaan.lowongan.index', ['status' => 'ditutup']))
            ->assertSee('Video Editor')->assertDontSee('Copywriter');
    }

    public function test_empty_state_dengan_tombol_buat_lowongan(): void
    {
        $this->actingAs($this->hr)->get(route('perusahaan.lowongan.index'))
            ->assertSee('Belum ada lowongan')
            ->assertSee('href="'.route('perusahaan.lowongan.create').'"', false);
    }

    public function test_pagination_lebih_dari_sepuluh(): void
    {
        JobPosting::factory()->count(12)->for($this->hr, 'company')->create();

        $this->actingAs($this->hr)->get(route('perusahaan.lowongan.index'))->assertSee('Halaman 1 dari 2');
    }

    // ---------- Buat & ubah ----------

    public function test_buat_lowongan_langsung_tampil_di_cari_lowongan_dan_profil_publik(): void
    {
        $this->actingAs($this->hr)->get(route('perusahaan.lowongan.create'))->assertOk()->assertSee('Buat lowongan baru');

        $this->post(route('perusahaan.lowongan.store'), $this->data())
            ->assertRedirect(route('perusahaan.lowongan.index'))
            ->assertSessionHas('status');

        $job = $this->hr->jobPostings()->firstOrFail();
        $this->assertSame('bulan', $job->salary_period);
        $this->assertSame('Rp2,5–4 juta / bulan', $job->salaryLabel());

        $mahasiswa = User::factory()->mahasiswa()->create();
        $this->actingAs($mahasiswa)->get(route('lowongan.index'))->assertSee('Junior UI/UX Designer');
        $this->get(route('perusahaan.publik', $this->hr))->assertSee('Junior UI/UX Designer');
        $this->get(route('lowongan.show', $job))->assertSee('Membuat wireframe di Figma.')->assertSee('per bulan · 15–20 jam / minggu');
    }

    public function test_nominal_tetap_per_jam(): void
    {
        $this->actingAs($this->hr)->post(route('perusahaan.lowongan.store'), $this->data(['salary_min' => 50000, 'salary_max' => null, 'salary_period' => 'jam']));

        $this->assertSame('Rp50 ribu / jam', $this->hr->jobPostings()->firstOrFail()->salaryLabel());
    }

    public function test_validasi_berbahasa_indonesia(): void
    {
        $this->actingAs($this->hr)->post(route('perusahaan.lowongan.store'), $this->data([
            'title' => '',
            'type' => 'magang',
            'salary_min' => 4000000,
            'salary_max' => 2500000,
            'description' => '',
            'status' => 'draft',
        ]))->assertSessionHasErrors([
            'title' => 'Judul pekerjaan wajib diisi.',
            'type' => 'Tipe pekerjaan yang dipilih tidak valid.',
            'salary_max' => 'Gaji maksimum tidak boleh lebih kecil dari gaji minimum.',
            'description' => 'Deskripsi pekerjaan wajib diisi.',
            'status' => 'Status yang dipilih tidak valid.',
        ]);

        $this->post(route('perusahaan.lowongan.store'), $this->data(['salary_min' => 2000000, 'salary_period' => null]))
            ->assertSessionHasErrors(['salary_period' => 'Pilih periode gaji (per jam, bulan, atau proyek).']);

        $this->assertDatabaseCount('job_postings', 0);
    }

    public function test_ubah_lowongan_dengan_form_yang_sama(): void
    {
        $job = JobPosting::factory()->for($this->hr, 'company')->create(['title' => 'Copywriter']);

        $this->actingAs($this->hr)->get(route('perusahaan.lowongan.edit', $job))
            ->assertOk()->assertSee('Ubah lowongan')->assertSee('value="Copywriter"', false);

        $this->put(route('perusahaan.lowongan.update', $job), $this->data(['title' => 'Senior Copywriter']))
            ->assertRedirect(route('perusahaan.lowongan.index'));
        $this->assertSame('Senior Copywriter', $job->fresh()->title);
    }

    // ---------- Tutup/Buka & hapus ----------

    public function test_tutup_lowongan_hilang_dari_cari_lowongan_tapi_tetap_di_lamaran_saya(): void
    {
        $job = JobPosting::factory()->for($this->hr, 'company')->create(['title' => 'Copywriter']);
        $mahasiswa = User::factory()->mahasiswa()->create();
        Application::factory()->for($mahasiswa, 'student')->for($job)->create();

        $this->actingAs($this->hr)->patch(route('perusahaan.lowongan.toggle', $job))->assertSessionHas('status');
        $this->assertSame('ditutup', $job->fresh()->status);

        $this->actingAs($mahasiswa)->get(route('lowongan.index'))->assertDontSee('Copywriter');
        $this->get(route('mahasiswa.lamaran'))->assertSee('Copywriter');
        $this->post(route('lowongan.lamar', $job))->assertSessionHasErrors('lowongan');

        $this->actingAs($this->hr)->patch(route('perusahaan.lowongan.toggle', $job));
        $this->assertSame('dibuka', $job->fresh()->status);
    }

    public function test_hapus_lowongan_tanpa_pelamar(): void
    {
        $job = JobPosting::factory()->for($this->hr, 'company')->create();

        $this->actingAs($this->hr)->delete(route('perusahaan.lowongan.destroy', $job))
            ->assertRedirect(route('perusahaan.lowongan.index'));
        $this->assertModelMissing($job);
    }

    public function test_lowongan_yang_punya_pelamar_tidak_bisa_dihapus(): void
    {
        $job = JobPosting::factory()->for($this->hr, 'company')->create();
        Application::factory()->for($job)->create();

        $this->actingAs($this->hr)->delete(route('perusahaan.lowongan.destroy', $job))
            ->assertSessionHasErrors(['jumlah_pelamar' => 'Lowongan yang sudah punya pelamar tidak bisa dihapus. Tutup saja.']);
        $this->assertModelExists($job);
    }

    // ---------- Otorisasi ----------

    public function test_hr_lain_tidak_bisa_mengubah_menutup_atau_menghapus(): void
    {
        $job = JobPosting::factory()->create(); // milik perusahaan lain

        $this->actingAs($this->hr)->get(route('perusahaan.lowongan.edit', $job))->assertForbidden();
        $this->put(route('perusahaan.lowongan.update', $job), $this->data())->assertForbidden();
        $this->patch(route('perusahaan.lowongan.toggle', $job))->assertForbidden();
        $this->delete(route('perusahaan.lowongan.destroy', $job))->assertForbidden();
        $this->get(route('perusahaan.lowongan.show', $job))->assertForbidden();
        $this->assertModelExists($job);
        $this->get('/perusahaan/lowongan/999999/edit')->assertNotFound();
    }

    public function test_mahasiswa_tidak_bisa_akses_route_kelola_lowongan(): void
    {
        $mahasiswa = User::factory()->mahasiswa()->create();

        $this->actingAs($mahasiswa)->get(route('perusahaan.lowongan.index'))->assertRedirect(route('mahasiswa.dashboard'));
        $this->post(route('perusahaan.lowongan.store'), $this->data())->assertRedirect(route('mahasiswa.dashboard'));
        $this->assertDatabaseCount('job_postings', 0);
    }

    public function test_tombol_kelola_lowongan_di_profil_perusahaan_aktif(): void
    {
        $this->actingAs($this->hr)->get(route('perusahaan.profil'))
            ->assertSee('href="'.route('perusahaan.lowongan.index').'"', false);
    }

    public function test_pratinjau_lowongan_untuk_hr(): void
    {
        $job = JobPosting::factory()->for($this->hr, 'company')->create(['title' => 'Copywriter', 'responsibilities' => 'Menulis caption.']);
        Application::factory()->count(2)->for($job)->create();

        $this->actingAs($this->hr)->get(route('perusahaan.lowongan.show', $job))
            ->assertOk()
            ->assertSee('Copywriter')
            ->assertSee('Menulis caption.')
            ->assertSeeInOrder(['Pelamar', '2']);
    }
}
