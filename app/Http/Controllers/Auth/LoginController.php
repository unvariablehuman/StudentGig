<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller (laravel/ui)
    |--------------------------------------------------------------------------
    |
    | Proses login & validasi tetap dari trait bawaan AuthenticatesUsers.
    | Yang diubah: form dibedakan per role (Masuk Mahasiswa / Masuk Perusahaan),
    | akun yang masuk lewat halaman role yang salah ditolak,
    | dan redirect setelah login mengikuti role user.
    |
    */

    use AuthenticatesUsers;

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /**
     * Tampilkan form login. $role datang dari route /masuk/{role}
     * (dibatasi whereIn di routes/web.php), default mahasiswa untuk /login.
     */
    public function showLoginForm(string $role = 'mahasiswa')
    {
        return view('auth.login', ['role' => $role]);
    }

    /**
     * Validasi form login: aturan bawaan + role halaman asal (hidden input).
     */
    protected function validateLogin(Request $request)
    {
        $request->validate([
            $this->username() => ['required', 'string'],
            'password' => ['required', 'string'],
            'role' => ['required', Rule::in(User::ROLES)],
        ]);
    }

    /**
     * Dipanggil trait setelah email & kata sandi benar.
     * Kalau role akun berbeda dengan halaman masuk yang dipakai, login dibatalkan
     * dan user diberi tahu halaman yang benar.
     */
    protected function authenticated(Request $request, $user)
    {
        if ($user->role === $request->input('role')) {
            return null;
        }

        $this->guard()->logout();
        $request->session()->regenerateToken();

        throw ValidationException::withMessages([
            $this->username() => __('auth.wrong_role', [
                'peran' => $user->role,
                'halaman' => $user->role === 'perusahaan' ? 'Masuk Perusahaan' : 'Masuk Mahasiswa',
            ]),
        ]);
    }

    /**
     * Redirect setelah login: dashboard sesuai role.
     */
    protected function redirectTo(): string
    {
        return route(auth()->user()->dashboardRoute());
    }
}
