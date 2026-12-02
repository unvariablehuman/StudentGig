<?php

namespace Tests\Feature;

use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfilPerusahaanTest extends TestCase
{
    use RefreshDatabase;

    private User $hr;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('public');

        $this->hr = User::factory()->perusahaan()->create(['name' => 'Kreasi Studio', 'email' => 'hr@kreasi.test']);
    }

    private function data(array $override = []): array
    {
        return array_merge([
            'name' => 'Kreasi Studio',
            'industry' => 'Desain & teknologi',
            'team_size' => '11-50',
            'city' => 'Jakarta',
            'address' => 'Jl. Kreatif No. 12, Jakarta Selatan',
            'nib' => '1234567890123',
            'description' => 'Studio desain dan teknologi.',
            'website' => 'https://kreasistudio.id',
            'contact_email' => 'hello@kreasistudio.id',
            'phone' => '0812 3456 7890',
        ], $override);
    }

    // ---------- Versi HR ----------

    public function test_hr_melihat_profil_perusahaannya(): void
    {
        $this->hr->perusahaanProfile->update(['industry' => 'Desain & teknologi', 'city' => 'Jakarta', 'team_size' => '11-50']);

        $this->actingAs($this->hr)->get(route('perusahaan.profil'))
            ->assertOk()
            ->assertSee('Profil perusahaan')
            ->assertSee('Kreasi Studio')
            ->assertSee('Desain &amp; teknologi · Jakarta', false)
            ->assertSee('Tim 11–50 orang')
            ->assertSee('Ruang untuk talenta muda.')
            ->assertSee('KS')                        // logo inisial
            ->assertDontSee('logo-perusahaan/', false)
            ->assertDontSee('Hubungi via WhatsApp');  // tombol hubungi hanya versi publik
    }

    public function test_update_profil_dengan_logo(): void
    {
        $this->actingAs($this->hr)
            ->put(route('perusahaan.profil.update'), $this->data(['logo' => UploadedFile::fake()->create('logo.png', 150, 'image/png')]))
            ->assertRedirect(route('perusahaan.profil'))
            ->assertSessionHas('status', 'Profil perusahaan berhasil disimpan.');

        $profile = $this->hr->fresh()->perusahaanProfile;
        $this->assertSame('11-50', $profile->team_size);
        $this->assertSame('hello@kreasistudio.id', $profile->contact_email);
        Storage::disk('public')->assertExists($profile->logo_path);

        $this->get(route('perusahaan.profil'))->assertSee($profile->logoUrl(), false);

        // Hapus logo → kembali ke inisial, file ikut terhapus.
        $old = $profile->logo_path;
        $this->put(route('perusahaan.profil.update'), $this->data(['remove_logo' => '1']));
        $this->assertNull($this->hr->fresh()->perusahaanProfile->logo_path);
        Storage::disk('public')->assertMissing($old);
    }

    public function test_validasi_berbahasa_indonesia(): void
    {
        $this->actingAs($this->hr)->put(route('perusahaan.profil.update'), $this->data([
            'name' => '',
            'nib' => '',
            'team_size' => '5000',
            'website' => 'bukan url',
            'contact_email' => 'bukan-email',
            'logo' => UploadedFile::fake()->create('logo.jpg', 3000, 'image/jpeg'),
        ]))->assertSessionHasErrors([
            'name' => 'Nama wajib diisi.',
            'nib' => 'Legalitas perusahaan wajib diisi.',
            'team_size' => 'Ukuran tim yang dipilih tidak valid.',
            'website' => 'Website harus berupa URL yang valid.',
            'contact_email' => 'Email kontak harus berupa alamat email yang valid.',
            'logo' => 'Ukuran logo maksimal 2 MB.',
        ]);

        $this->put(route('perusahaan.profil.update'), $this->data(['logo' => UploadedFile::fake()->create('logo.pdf', 100, 'application/pdf')]))
            ->assertSessionHasErrors(['logo' => 'Logo perusahaan harus berupa gambar.']);
    }

    // ---------- Policy ----------

    public function test_policy_hanya_pemilik_yang_boleh_mengubah(): void
    {
        $other = User::factory()->perusahaan()->create();
        $mahasiswa = User::factory()->mahasiswa()->create();

        $this->assertTrue($this->hr->can('update', $this->hr->perusahaanProfile));
        $this->assertFalse($this->hr->can('update', $other->perusahaanProfile));
        $this->assertFalse($mahasiswa->can('update', $this->hr->perusahaanProfile));
        $this->assertTrue($mahasiswa->can('view', $this->hr->perusahaanProfile));
    }

    public function test_route_hr_tertutup_untuk_mahasiswa_dan_tamu(): void
    {
        $this->get(route('perusahaan.profil'))->assertRedirect(route('login'));

        $this->actingAs(User::factory()->mahasiswa()->create())
            ->put(route('perusahaan.profil.update'), $this->data())
            ->assertRedirect(route('mahasiswa.dashboard'));
        $this->assertSame('Kreasi Studio', $this->hr->fresh()->name);
    }

    // ---------- Versi publik ----------

    public function test_profil_publik_menampilkan_info_dan_hanya_lowongan_dibuka(): void
    {
        $this->hr->perusahaanProfile->update(['phone' => '0812 3456 7890', 'contact_email' => 'hello@kreasistudio.id', 'description' => 'Studio desain.']);
        JobPosting::factory()->for($this->hr, 'company')->create(['title' => 'Junior UI/UX Designer']);
        JobPosting::factory()->for($this->hr, 'company')->ditutup()->create(['title' => 'Lowongan Lama']);

        $mahasiswa = User::factory()->mahasiswa()->create();

        $this->actingAs($mahasiswa)->get(route('perusahaan.publik', $this->hr))
            ->assertOk()
            ->assertSee('Kreasi Studio')
            ->assertSee('Studio desain.')
            ->assertSee('Lowongan dibuka')
            ->assertSee('Junior UI/UX Designer')
            ->assertDontSee('Lowongan Lama')
            ->assertSee('href="https://wa.me/6281234567890"', false)
            ->assertSee('mailto:hello@kreasistudio.id', false)
            ->assertDontSee('Edit profil');
    }

    public function test_id_yang_bukan_perusahaan_404(): void
    {
        $mahasiswa = User::factory()->mahasiswa()->create();

        $this->actingAs($mahasiswa)->get(route('perusahaan.publik', $mahasiswa))->assertNotFound();
        $this->get('/perusahaan/999999')->assertNotFound();
    }

    public function test_link_lihat_profil_perusahaan_di_detail_lowongan_aktif(): void
    {
        $job = JobPosting::factory()->for($this->hr, 'company')->create();
        $mahasiswa = User::factory()->mahasiswa()->create();

        $this->actingAs($mahasiswa)->get(route('lowongan.show', $job))
            ->assertSee('href="'.route('perusahaan.publik', $this->hr).'"', false);
    }
}
