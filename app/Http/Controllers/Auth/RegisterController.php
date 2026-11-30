<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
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
    | Yang diubah: validasi & penyimpanan kolom role, form per role,
    | dan redirect setelah daftar mengikuti role user.
    |
    */

    use RegistersUsers;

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
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'role' => ['required', Rule::in(User::ROLES)],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    protected function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'password' => Hash::make($data['password']),
        ]);
    }

    /**
     * Redirect setelah daftar: dashboard sesuai role.
     */
    protected function redirectTo(): string
    {
        return route(auth()->user()->dashboardRoute());
    }
}
