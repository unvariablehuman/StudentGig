<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthRoleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function registerData(array $override = []): array
    {
        return array_merge([
            'name' => 'Kreasi Studio',
            'email' => 'hr@kreasi.test',
            'role' => 'perusahaan',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ], $override);
    }

    public function test_beranda_tampil(): void
    {
        $this->get('/')->assertOk()->assertSee('StudentGig')->assertSee('Masuk / Daftar');
    }

    public function test_daftar_perusahaan_diarahkan_ke_dashboard_perusahaan(): void
    {
        $this->post('/register', $this->registerData())
            ->assertRedirect(route('perusahaan.dashboard'));

        $this->assertDatabaseHas('users', ['email' => 'hr@kreasi.test', 'role' => 'perusahaan']);
    }

    public function test_role_tidak_valid_ditolak_dengan_pesan_indonesia(): void
    {
        $this->post('/register', $this->registerData(['role' => 'admin', 'name' => '']))
            ->assertSessionHasErrors([
                'role' => 'Peran yang dipilih tidak valid.',
                'name' => 'Nama wajib diisi.',
            ]);
    }

    public function test_login_salah_menampilkan_pesan_indonesia(): void
    {
        User::factory()->create(['email' => 'jane@kampus.test', 'role' => 'mahasiswa']);

        $this->post('/login', ['email' => 'jane@kampus.test', 'password' => 'salah'])
            ->assertSessionHasErrors(['email' => 'Email atau kata sandi tidak cocok.']);
    }

    public function test_login_mahasiswa_diarahkan_ke_dashboard_mahasiswa(): void
    {
        User::factory()->create(['email' => 'jane@kampus.test', 'role' => 'mahasiswa']);

        $this->post('/login', ['email' => 'jane@kampus.test', 'password' => 'password'])
            ->assertRedirect(route('mahasiswa.dashboard'));
    }

    public function test_middleware_role_membatasi_dashboard(): void
    {
        $mahasiswa = User::factory()->create(['role' => 'mahasiswa']);

        $this->actingAs($mahasiswa)->get('/perusahaan/dashboard')
            ->assertRedirect(route('mahasiswa.dashboard'));
        $this->actingAs($mahasiswa)->get('/mahasiswa/dashboard')->assertOk();
    }

    public function test_tamu_diarahkan_ke_login_dan_user_login_tidak_bisa_buka_login(): void
    {
        $this->get('/mahasiswa/dashboard')->assertRedirect(route('login'));

        $hr = User::factory()->create(['role' => 'perusahaan']);
        $this->actingAs($hr)->get('/login')->assertRedirect(route('perusahaan.dashboard'));
    }

    public function test_route_masuk_hanya_untuk_role_yang_ada(): void
    {
        $this->get('/masuk/mahasiswa')->assertOk();
        $this->get('/daftar/perusahaan')->assertOk();
        $this->get('/masuk/admin')->assertNotFound();
    }
}
