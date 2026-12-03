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
            'address' => 'Jl. Sudirman No. 1, Jakarta',
            'industry' => 'Desain & teknologi',
            'nib' => '1234567890123',
            'phone' => '+62 812 3456 7890',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ], $override);
    }

    public function test_daftar_perusahaan_menyimpan_profil_perusahaan(): void
    {
        $this->post('/register', $this->registerData());

        $user = User::where('email', 'hr@kreasi.test')->firstOrFail();
        $this->assertDatabaseHas('perusahaan_profiles', [
            'user_id' => $user->id, 'nib' => '1234567890123', 'industry' => 'Desain & teknologi',
        ]);
        $this->assertDatabaseCount('mahasiswa_profiles', 0);
    }

    public function test_daftar_mahasiswa_menyimpan_telepon_tanpa_field_perusahaan(): void
    {
        $this->post('/register', [
            'name' => 'Jane Doe', 'email' => 'jane@kampus.test', 'role' => 'mahasiswa',
            'phone' => '081234567890', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('mahasiswa.dashboard'));

        $user = User::where('email', 'jane@kampus.test')->firstOrFail();
        $this->assertDatabaseHas('mahasiswa_profiles', ['user_id' => $user->id, 'phone' => '081234567890']);
        $this->assertDatabaseCount('perusahaan_profiles', 0);
    }

    public function test_field_perusahaan_wajib_dan_telepon_divalidasi(): void
    {
        $this->post('/register', $this->registerData(['nib' => '', 'address' => '', 'phone' => 'abc']))
            ->assertSessionHasErrors([
                'nib' => 'Legalitas perusahaan wajib diisi.',
                'address' => 'Alamat perusahaan wajib diisi.',
                'phone' => 'Nomor telepon hanya boleh berisi angka, spasi, + dan -, minimal 8 digit.',
            ]);
        $this->assertGuest();
    }

    public function test_halaman_daftar_menampilkan_field_sesuai_role(): void
    {
        $this->get('/daftar/perusahaan')->assertOk()
            ->assertSee('Kenalkan perusahaanmu.')
            ->assertSee('name="nib"', false)
            ->assertSee('name="password_confirmation"', false);

        $this->get('/daftar/mahasiswa')->assertOk()
            ->assertSee('Mulai langkah barumu.')
            ->assertDontSee('name="nib"', false);
    }

    public function test_error_validasi_dan_old_input_tampil_di_form(): void
    {
        $this->from('/daftar/perusahaan')
            ->followingRedirects()
            ->post('/register', $this->registerData(['nib' => '']))
            ->assertSee('Legalitas perusahaan wajib diisi.')
            ->assertSee('value="Kreasi Studio"', false)
            ->assertSee('aria-invalid="true"', false);
    }

    public function test_beranda_tampil(): void
    {
        $this->get('/')->assertOk()->assertSee('StudentGig')->assertSee('Sudah punya akun?');
    }

    public function test_beranda_mengarah_ke_pilih_peran(): void
    {
        $this->get('/')->assertSee(route('pilih-peran'), false);
    }

    public function test_pilih_peran_menampilkan_dua_peran(): void
    {
        $this->get('/pilih-peran')
            ->assertOk()
            ->assertSee('Satu platform, banyak kesempatan.')
            ->assertSee(route('login.role', 'mahasiswa'), false)
            ->assertSee(route('login.role', 'perusahaan'), false)
            ->assertSee(route('beranda'), false);
    }

    public function test_user_login_dari_pilih_peran_diarahkan_ke_dashboard(): void
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);

        $this->actingAs($user)->get('/pilih-peran')->assertRedirect(route('mahasiswa.dashboard'));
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

        $this->post('/login', ['email' => 'jane@kampus.test', 'password' => 'salah', 'role' => 'mahasiswa'])
            ->assertSessionHasErrors(['email' => 'Email atau kata sandi tidak cocok.']);
    }

    public function test_login_mahasiswa_diarahkan_ke_dashboard_mahasiswa(): void
    {
        User::factory()->create(['email' => 'jane@kampus.test', 'role' => 'mahasiswa']);

        $this->post('/login', ['email' => 'jane@kampus.test', 'password' => 'password', 'role' => 'mahasiswa'])
            ->assertRedirect(route('mahasiswa.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_akun_mahasiswa_ditolak_di_halaman_masuk_perusahaan(): void
    {
        User::factory()->create(['email' => 'jane@kampus.test', 'role' => 'mahasiswa']);

        $this->from(route('login.role', 'perusahaan'))
            ->post('/login', ['email' => 'jane@kampus.test', 'password' => 'password', 'role' => 'perusahaan'])
            ->assertRedirect(route('login.role', 'perusahaan'))
            ->assertSessionHasErrors([
                'email' => 'Akun ini terdaftar sebagai mahasiswa. Silakan masuk lewat halaman Masuk Mahasiswa.',
            ]);
        $this->assertGuest();
    }

    public function test_akun_perusahaan_ditolak_di_halaman_masuk_mahasiswa(): void
    {
        User::factory()->create(['email' => 'hr@kreasi.test', 'role' => 'perusahaan']);

        $this->post('/login', ['email' => 'hr@kreasi.test', 'password' => 'password', 'role' => 'mahasiswa'])
            ->assertSessionHasErrors([
                'email' => 'Akun ini terdaftar sebagai perusahaan. Silakan masuk lewat halaman Masuk Perusahaan.',
            ]);
        $this->assertGuest();
    }

    public function test_login_tanpa_role_ditolak(): void
    {
        User::factory()->create(['email' => 'jane@kampus.test', 'role' => 'mahasiswa']);

        $this->post('/login', ['email' => 'jane@kampus.test', 'password' => 'password'])
            ->assertSessionHasErrors(['role' => 'Peran wajib diisi.']);
        $this->assertGuest();
    }

    public function test_form_masuk_dan_daftar_mengirim_role_halaman(): void
    {
        $this->get('/masuk/perusahaan')->assertSee('name="role" value="perusahaan"', false);
        $this->get('/daftar/mahasiswa')->assertSee('name="role" value="mahasiswa"', false);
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
