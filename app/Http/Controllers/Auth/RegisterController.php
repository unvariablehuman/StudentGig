<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller (laravel/ui)
    |--------------------------------------------------------------------------
    |
    | Proses registrasi tetap dari trait bawaan RegistersUsers.
    | Yang diubah: validasi & penyimpanan kolom role, field profil per role
    | (mahasiswa_profiles / perusahaan_profiles), form per role,
    | dan redirect setelah daftar mengikuti role user.
    |
    */

    use RegistersUsers;

    /** Format nomor telepon: angka, spasi, +, -, minimal 8 karakter. */
    private const PHONE_RULE = 'regex:/^\+?[0-9][0-9\s\-]{7,19}$/';

    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Tampilkan form daftar. $role datang dari route /daftar/{role}.
     */
    public function showRegistrationForm(string $role = 'mahasiswa')
    {
        return view('auth.register', ['role' => $role]);
    }

    /**
     * Validasi data registrasi (pesan error: lang/id/validation.php).
     * Field khusus perusahaan memakai aturan bawaan required_if.
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'role' => ['required', Rule::in(User::ROLES)],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['required', 'string', 'max:20', self::PHONE_RULE],
            'address' => ['required_if:role,perusahaan', 'nullable', 'string', 'max:500'],
            'industry' => ['required_if:role,perusahaan', 'nullable', 'string', 'max:100'],
            'nib' => ['required_if:role,perusahaan', 'nullable', 'string', 'max:50'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    /**
     * Simpan user + profil sesuai role dalam satu transaksi.
     */
    protected function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'role' => $data['role'],
                'password' => Hash::make($data['password']),
            ]);

            match ($user->role) {
                'perusahaan' => $user->perusahaanProfile()->create([
                    'address' => $data['address'],
                    'industry' => $data['industry'],
                    'nib' => $data['nib'],
                    'phone' => $data['phone'],
                ]),
                default => $user->mahasiswaProfile()->create([
                    'phone' => $data['phone'],
                ]),
            };

            return $user;
        });
    }

    /**
     * Redirect setelah daftar: dashboard sesuai role.
     */
    protected function redirectTo(): string
    {
        return route(auth()->user()->dashboardRoute());
    }
}
