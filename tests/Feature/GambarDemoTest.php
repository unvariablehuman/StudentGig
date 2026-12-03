<?php

namespace Tests\Feature;

use App\Models\JobPosting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GambarDemoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('public');
    }

    public function test_seeder_menyalin_logo_dan_avatar_demo_tanpa_file_ganda(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class); // dijalankan ulang

        $this->assertCount(10, Storage::disk('public')->files('logo-perusahaan'));
        $this->assertCount(4, Storage::disk('public')->files('foto-profil'));
        Storage::disk('public')->assertExists(['logo-perusahaan/demo-kreasi-studio.svg', 'foto-profil/demo-jane.svg']);

        $kreasi = User::firstWhere('email', 'hr@kreasi.test');
        $jane = User::firstWhere('email', 'jane@studentgig.test');
        $this->assertSame('logo-perusahaan/demo-kreasi-studio.svg', $kreasi->perusahaanProfile->logo_path);
        $this->assertSame('foto-profil/demo-jane.svg', $jane->mahasiswaProfile->photo_path);
        $this->assertSame(10, \App\Models\PerusahaanProfile::whereNotNull('logo_path')->count());
    }

    public function test_file_sumber_tidak_ada_tetap_inisial(): void
    {
        $method = new \ReflectionMethod(DatabaseSeeder::class, 'demoImage');

        $this->assertNull($method->invoke(new DatabaseSeeder, 'logos/tidak-ada.svg', 'logo-perusahaan/demo-tidak-ada.svg'));
        Storage::disk('public')->assertMissing('logo-perusahaan/demo-tidak-ada.svg');
    }

    public function test_logo_dan_avatar_tampil_di_halaman(): void
    {
        $this->seed(DatabaseSeeder::class);
        $jane = User::firstWhere('email', 'jane@studentgig.test');
        $kreasi = User::firstWhere('email', 'hr@kreasi.test');
        $job = JobPosting::where('user_id', $kreasi->id)->firstOrFail();
        $logo = asset('storage/logo-perusahaan/demo-kreasi-studio.svg');
        $avatar = asset('storage/foto-profil/demo-jane.svg');

        $this->actingAs($jane)->get(route('lowongan.index'))->assertSee('src="'.$logo.'"', false);
        $this->get(route('lowongan.show', $job))->assertSee('src="'.$logo.'"', false);
        $this->get(route('perusahaan.publik', $kreasi))->assertSee('src="'.$logo.'"', false);
        $this->get(route('mahasiswa.profil'))->assertSee('src="'.$avatar.'"', false);

        $this->actingAs($kreasi)->get(route('perusahaan.profil'))->assertSee('src="'.$logo.'"', false);
        $this->get(route('perusahaan.pelamar.index'))->assertSee('src="'.$avatar.'"', false);
    }

    public function test_upload_svg_oleh_pengguna_tetap_ditolak(): void
    {
        $svg = fn () => UploadedFile::fake()->createWithContent('logo.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>');

        $mahasiswa = User::factory()->mahasiswa()->create();
        $this->actingAs($mahasiswa)->put(route('mahasiswa.profil.update'), [
            'name' => $mahasiswa->name, 'email' => $mahasiswa->email, 'photo' => $svg(),
        ])->assertSessionHasErrors('photo');
        $this->assertNull($mahasiswa->mahasiswaProfile->fresh()->photo_path);

        $hr = User::factory()->perusahaan()->create();
        $this->actingAs($hr)->put(route('perusahaan.profil.update'), [
            'name' => $hr->name, 'email' => $hr->email, 'logo' => $svg(),
        ])->assertSessionHasErrors('logo');
        $this->assertNull($hr->perusahaanProfile->fresh()->logo_path);

        $this->assertCount(0, Storage::disk('public')->allFiles());
    }
}
