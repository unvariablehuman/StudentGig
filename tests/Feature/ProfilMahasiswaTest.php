<?php

namespace Tests\Feature;

use App\Models\Experience;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfilMahasiswaTest extends TestCase
{
    use RefreshDatabase;

    private User $jane;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('public');

        $this->jane = User::factory()->mahasiswa()->create(['name' => 'Jane Doe', 'email' => 'jane@kampus.test']);
    }

    private function profileData(array $override = []): array
    {
        return array_merge([
            'name' => 'Jane Doe',
            'email' => 'jane@kampus.test',
            'phone' => '+62 812 3456 7890',
            'university' => 'Universitas Negeri Jakarta',
            'major' => 'DKV',
            'semester' => 6,
            'city' => 'Jakarta, Indonesia',
            'bio' => 'Saya suka desain produk.',
            'portfolio_url' => 'https://behance.net/janedoe',
        ], $override);
    }

    // ---------- Profil ----------

    public function test_profil_menampilkan_data_keahlian_pengalaman_dan_avatar_inisial(): void
    {
        $this->jane->mahasiswaProfile->update(['university' => 'Universitas Negeri Jakarta', 'major' => 'DKV', 'semester' => 6, 'portfolio_url' => 'https://behance.net/janedoe']);
        $this->jane->skills()->create(['name' => 'Figma']);
        Experience::factory()->for($this->jane)->create([
            'title' => 'UI/UX Designer', 'organization' => 'BEM Fakultas', 'type' => 'organisasi', 'start_date' => '2026-02-01', 'end_date' => null,
        ]);

        $this->actingAs($this->jane)->get(route('mahasiswa.profil'))
            ->assertOk()
            ->assertSee('Profil mahasiswa')
            ->assertSee('Mahasiswa DKV · Universitas Negeri Jakarta · Semester 6')
            ->assertSee('Figma')
            ->assertSee('UI/UX Designer · BEM Fakultas')
            ->assertSee('Organisasi · Februari 2026 – Sekarang')
            ->assertSee('behance.net/janedoe')
            ->assertSee('JD')                        // avatar inisial karena belum ada foto
            ->assertDontSee('foto-profil/', false)
            ->assertDontSee('Hubungi via WhatsApp'); // tombol hubungi hanya untuk HR
    }

    public function test_komponen_profil_versi_hr_menampilkan_tombol_hubungi(): void
    {
        $this->jane->load(['mahasiswaProfile', 'skills', 'experiences']);

        $html = $this->blade('<x-student-profile :student="$s" viewer="hr" />', ['s' => $this->jane]);

        $html->assertSee('Hubungi via WhatsApp')->assertSee('mailto:jane@kampus.test', false);
    }

    // ---------- Edit profil & foto ----------

    public function test_update_profil_dengan_foto(): void
    {
        $this->actingAs($this->jane)
            ->put(route('mahasiswa.profil.update'), $this->profileData(['photo' => UploadedFile::fake()->create('jane.jpg', 120, 'image/jpeg')]))
            ->assertRedirect(route('mahasiswa.profil'))
            ->assertSessionHas('status', 'Profil berhasil disimpan.');

        $profile = $this->jane->fresh()->mahasiswaProfile;
        $this->assertSame('Universitas Negeri Jakarta', $profile->university);
        $this->assertNotNull($profile->photo_path);
        Storage::disk('public')->assertExists($profile->photo_path);

        $this->get(route('mahasiswa.profil'))->assertSee($profile->photoUrl(), false);
    }

    public function test_foto_diganti_menghapus_file_lama_dan_bisa_dihapus(): void
    {
        $this->actingAs($this->jane)->put(route('mahasiswa.profil.update'), $this->profileData(['photo' => UploadedFile::fake()->create('a.jpg', 120, 'image/jpeg')]));
        $old = $this->jane->fresh()->mahasiswaProfile->photo_path;

        $this->put(route('mahasiswa.profil.update'), $this->profileData(['photo' => UploadedFile::fake()->create('b.png', 120, 'image/png')]));
        Storage::disk('public')->assertMissing($old);

        $this->put(route('mahasiswa.profil.update'), $this->profileData(['remove_photo' => '1']));
        $this->assertNull($this->jane->fresh()->mahasiswaProfile->photo_path);
    }

    public function test_validasi_foto_dan_data_profil_berbahasa_indonesia(): void
    {
        $this->actingAs($this->jane)
            ->put(route('mahasiswa.profil.update'), $this->profileData([
                'name' => '',
                'portfolio_url' => 'bukan-url',
                'semester' => 20,
                'photo' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
            ]))
            ->assertSessionHasErrors([
                'name' => 'Nama wajib diisi.',
                'portfolio_url' => 'Tautan portofolio harus berupa URL yang valid.',
                'semester' => 'Semester harus bernilai antara 1 sampai 14.',
                'photo' => 'Foto profil harus berupa gambar.',
            ]);

        $this->put(route('mahasiswa.profil.update'), $this->profileData(['photo' => UploadedFile::fake()->create('besar.jpg', 3000, 'image/jpeg')]))
            ->assertSessionHasErrors(['photo' => 'Ukuran foto profil maksimal 2 MB.']);
    }

    public function test_email_tidak_boleh_dipakai_akun_lain(): void
    {
        User::factory()->create(['email' => 'dipakai@kampus.test']);

        $this->actingAs($this->jane)->put(route('mahasiswa.profil.update'), $this->profileData(['email' => 'dipakai@kampus.test']))
            ->assertSessionHasErrors(['email' => 'Email ini sudah terdaftar. Silakan masuk.']);

        // Email sendiri boleh tetap sama.
        $this->put(route('mahasiswa.profil.update'), $this->profileData())->assertSessionHasNoErrors();
    }

    // ---------- Keahlian (CRUD) ----------

    public function test_crud_keahlian(): void
    {
        $this->actingAs($this->jane)->post(route('mahasiswa.keahlian.store'), ['name' => 'Figma'])->assertSessionHasNoErrors();
        $skill = $this->jane->skills()->firstOrFail();

        $this->get(route('mahasiswa.keahlian.index'))->assertOk()->assertSee('Figma')->assertSee('UX Research');

        $this->put(route('mahasiswa.keahlian.update', $skill->id), ['name' => 'Figma Prototyping'])
            ->assertRedirect(route('mahasiswa.keahlian.index'));
        $this->assertSame('Figma Prototyping', $skill->fresh()->name);

        $this->delete(route('mahasiswa.keahlian.destroy', $skill->id))->assertSessionHasNoErrors();
        $this->assertDatabaseCount('skills', 0);
    }

    public function test_keahlian_tidak_boleh_dobel_dan_wajib_diisi(): void
    {
        $this->jane->skills()->create(['name' => 'Figma']);

        $this->actingAs($this->jane)->post(route('mahasiswa.keahlian.store'), ['name' => '  Figma '])
            ->assertSessionHasErrors(['name' => 'Keahlian ini sudah ada di profilmu.']);
        $this->post(route('mahasiswa.keahlian.store'), ['name' => ''])
            ->assertSessionHasErrors(['name' => 'Nama wajib diisi.']);

        // Mahasiswa lain boleh punya keahlian bernama sama.
        $other = User::factory()->mahasiswa()->create();
        $this->actingAs($other)->post(route('mahasiswa.keahlian.store'), ['name' => 'Figma'])->assertSessionHasNoErrors();
    }

    public function test_tidak_bisa_mengubah_atau_menghapus_keahlian_orang_lain(): void
    {
        $other = User::factory()->mahasiswa()->create();
        $skill = $other->skills()->create(['name' => 'Laravel']);

        $this->actingAs($this->jane)->put(route('mahasiswa.keahlian.update', $skill->id), ['name' => 'X'])->assertNotFound();
        $this->delete(route('mahasiswa.keahlian.destroy', $skill->id))->assertNotFound();
        $this->assertDatabaseHas('skills', ['id' => $skill->id, 'name' => 'Laravel']);
    }

    // ---------- Pengalaman (CRUD) ----------

    public function test_crud_pengalaman(): void
    {
        $data = [
            'title' => 'Lead Designer', 'organization' => 'UX Challenge 2026', 'type' => 'lomba',
            'location' => 'Jakarta', 'start_date' => '2026-07', 'end_date' => '2026-09',
            'description' => 'Memimpin tim desain.', 'link' => 'https://behance.net/janedoe/challenge',
        ];

        $this->actingAs($this->jane)->post(route('mahasiswa.pengalaman.store'), $data)
            ->assertRedirect(route('mahasiswa.profil.edit'));
        $experience = $this->jane->experiences()->firstOrFail();
        $this->assertSame('Lomba · Juli – September 2026', $experience->metaLabel());

        $this->get(route('mahasiswa.pengalaman.edit', $experience->id))->assertOk()->assertSee('value="2026-07"', false);

        $this->put(route('mahasiswa.pengalaman.update', $experience->id), array_merge($data, ['end_date' => null, 'is_current' => '1']))
            ->assertRedirect(route('mahasiswa.profil.edit'));
        $this->assertNull($experience->fresh()->end_date);
        $this->assertSame('Lomba · Juli 2026 – Sekarang', $experience->fresh()->metaLabel());

        $this->delete(route('mahasiswa.pengalaman.destroy', $experience->id));
        $this->assertDatabaseCount('experiences', 0);
    }

    public function test_validasi_pengalaman(): void
    {
        $this->actingAs($this->jane)->post(route('mahasiswa.pengalaman.store'), [
            'title' => '', 'organization' => 'BEM', 'type' => 'magang', 'start_date' => '2026-09', 'end_date' => '2026-07',
        ])->assertSessionHasErrors([
            'title' => 'Jabatan / peran wajib diisi.',
            'type' => 'Jenis pengalaman yang dipilih tidak valid.',
            'end_date' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
        ]);

        $this->post(route('mahasiswa.pengalaman.store'), [
            'title' => 'Ketua', 'organization' => 'BEM', 'type' => 'organisasi', 'start_date' => '2026-01',
        ])->assertSessionHasErrors(['end_date' => 'Tanggal selesai wajib diisi, atau centang "Masih berlangsung".']);
    }

    public function test_tidak_bisa_mengubah_pengalaman_orang_lain(): void
    {
        $experience = Experience::factory()->create();

        $this->actingAs($this->jane)->get(route('mahasiswa.pengalaman.edit', $experience->id))->assertNotFound();
        $this->delete(route('mahasiswa.pengalaman.destroy', $experience->id))->assertNotFound();
        $this->assertDatabaseCount('experiences', 1);
    }

    // ---------- Akses & kelengkapan ----------

    public function test_kelengkapan_profil_dihitung_dari_data_asli(): void
    {
        $this->assertSame(10, $this->jane->profileCompleteness()); // hanya telepon

        $this->actingAs($this->jane)->put(route('mahasiswa.profil.update'), $this->profileData()); // telepon + 6 field profil
        $this->jane->skills()->create(['name' => 'Figma']);
        $this->assertSame(80, $this->jane->fresh()->profileCompleteness()); // 8/10: belum ada foto & pengalaman

        $this->get(route('mahasiswa.dashboard'))->assertSee('Profilmu sudah 80% lengkap.');
    }

    public function test_hanya_mahasiswa_yang_bisa_membuka_profil(): void
    {
        $this->get(route('mahasiswa.profil'))->assertRedirect(route('login'));

        $hr = User::factory()->perusahaan()->create();
        $this->actingAs($hr)->get(route('mahasiswa.profil.edit'))->assertRedirect(route('perusahaan.dashboard'));
    }
}
