<?php

namespace Tests\Feature;

use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BerandaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_hero_punya_dua_tombol_peran_dan_link_masuk(): void
    {
        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('Kerja part-time yang pas dengan jadwal kuliahmu.')
            ->assertSeeInOrder(['Saya mahasiswa', 'Saya perusahaan', 'Sudah punya akun?', 'Masuk'])
            ->assertSee('href="'.route('register.role', 'mahasiswa').'"', false)
            ->assertSee('href="'.route('register.role', 'perusahaan').'"', false)
            ->assertSee('href="'.route('pilih-peran').'"', false)
            ->assertSee('Cara kerja')
            ->assertSeeInOrder(['Lengkapi profil', 'Lamar lowongan', 'Dihubungi perusahaan'])
            ->assertSee('WhatsApp atau email')
            ->assertSee('SDG 8');
    }

    public function test_tiga_lowongan_dibuka_terbaru_mengarah_ke_masuk_mahasiswa(): void
    {
        $company = User::factory()->perusahaan()->create(['name' => 'Kreasi Studio']);
        foreach (['Lama sekali', 'Kedua', 'Ketiga', 'Paling baru'] as $i => $title) {
            JobPosting::factory()->for($company, 'company')->create(['title' => $title, 'created_at' => now()->subDays(10 - $i)]);
        }
        $closed = JobPosting::factory()->ditutup()->for($company, 'company')->create(['title' => 'Sudah ditutup', 'created_at' => now()]);

        $response = $this->get(route('beranda'))
            ->assertSee('Lowongan terbaru')
            ->assertSeeInOrder(['Paling baru', 'Ketiga', 'Kedua'])
            ->assertDontSee('Lama sekali')
            ->assertDontSee('Sudah ditutup')
            ->assertSee('href="'.route('login.role', 'mahasiswa').'"', false);

        // Tamu belum bisa membuka detail lowongan, jadi kartu tidak mengarah ke halaman detail.
        foreach (JobPosting::all() as $job) {
            $response->assertDontSee('href="'.route('lowongan.show', $job).'"', false);
        }
        $this->assertSame(3, substr_count($response->getContent(), 'Lihat detail'));
        $this->assertNotNull($closed);
    }

    public function test_angka_lowongan_dibuka_dan_perusahaan_dari_database(): void
    {
        $companies = User::factory()->perusahaan()->count(2)->create();
        JobPosting::factory()->count(3)->for($companies[0], 'company')->create();
        JobPosting::factory()->ditutup()->for($companies[1], 'company')->create();

        $this->get(route('beranda'))
            ->assertSeeInOrder(['Lowongan dibuka', '>3</dd>', 'Perusahaan bergabung', '>2</dd>'], false);
    }

    public function test_database_kosong_bagian_lowongan_dan_angka_disembunyikan(): void
    {
        $this->get(route('beranda'))
            ->assertOk()
            ->assertDontSee('Lowongan terbaru')
            ->assertDontSee('Lowongan dibuka')
            ->assertDontSee('Perusahaan bergabung')
            ->assertDontSee('Lihat detail')
            ->assertSee('Cara kerja');
    }

    public function test_hanya_lowongan_ditutup_tetap_tanpa_cuplikan(): void
    {
        JobPosting::factory()->ditutup()->create();

        $this->get(route('beranda'))
            ->assertDontSee('Lowongan terbaru')
            ->assertDontSee('Lowongan dibuka')
            ->assertSee('Perusahaan bergabung');
    }

    public function test_ilustrasi_dan_section_untuk_mahasiswa_dan_perusahaan(): void
    {
        $this->get(route('beranda'))
            ->assertSee('src="'.asset('images/beranda-kerja-fleksibel.svg').'"', false)
            ->assertSeeInOrder(['Untuk mahasiswa', 'Daftar sebagai mahasiswa', 'Untuk perusahaan', 'Daftar sebagai perusahaan'])
            ->assertSee('Hubungi kandidat langsung lewat WhatsApp atau email.');

        $this->assertFileExists(public_path('images/beranda-kerja-fleksibel.svg'));
    }

    public function test_ilustrasi_bersih_dan_hanya_memakai_warna_token_plus_warna_kulit(): void
    {
        $svg = file_get_contents(public_path('images/beranda-kerja-fleksibel.svg'));

        $this->assertDoesNotMatchRegularExpression('/<script|\son[a-z]+=|href=|url\(|<foreignObject|<use/i', $svg);
        preg_match_all('/#[0-9a-f]{6}/i', $svg, $colors);
        // Token StudentGig + satu pengecualian khusus ilustrasi: warna kulit netral #f1cdb3.
        $tokens = ['#163d3a', '#246a61', '#80cbc4', '#b4ebe6', '#dfe9e5', '#eef7f4', '#fbf8ef', '#ffb433', '#ffffff', '#f1cdb3'];
        $this->assertSame([], array_values(array_diff(array_unique(array_map('strtolower', $colors[0])), $tokens)));
    }

    public function test_user_login_melihat_tombol_buka_dashboard(): void
    {
        $job = JobPosting::factory()->create(['title' => 'Desainer konten']);

        $mahasiswa = User::factory()->mahasiswa()->create(['name' => 'Jane Doe']);
        $this->actingAs($mahasiswa)->get(route('beranda'))
            ->assertOk()
            ->assertSee('Buka dashboard')
            ->assertSee('href="'.route('mahasiswa.dashboard').'"', false)
            ->assertSee('Jane Doe')
            ->assertDontSee('Sudah punya akun?')
            ->assertDontSee('Daftar sebagai mahasiswa')
            // Mahasiswa yang sudah masuk langsung ke detail lowongan.
            ->assertSee('href="'.route('lowongan.show', $job).'"', false)
            ->assertSee('href="'.route('lowongan.index').'"', false);

        $this->actingAs(User::factory()->perusahaan()->create())->get(route('beranda'))
            ->assertOk()
            ->assertSee('href="'.route('perusahaan.dashboard').'"', false)
            ->assertDontSee('href="'.route('lowongan.show', $job).'"', false)
            ->assertDontSee('Lihat semua lowongan');
    }

    public function test_logo_di_dashboard_mengarah_ke_beranda(): void
    {
        foreach ([[User::factory()->mahasiswa()->create(), 'mahasiswa.dashboard'], [User::factory()->perusahaan()->create(), 'perusahaan.dashboard']] as [$user, $route]) {
            $html = $this->actingAs($user)->get(route($route))->getContent();

            // Logo di sidebar dan logo kecil di header HP.
            $this->assertSame(2, preg_match_all('/<a\s+href="'.preg_quote(route('beranda'), '/').'"[^>]*aria-label="StudentGig, ke Beranda"/', $html));
        }
    }
}
