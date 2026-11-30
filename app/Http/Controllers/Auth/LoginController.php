<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller (laravel/ui)
    |--------------------------------------------------------------------------
    |
    | Proses login & validasi tetap dari trait bawaan AuthenticatesUsers.
    | Yang diubah: form dibedakan per role (Masuk Mahasiswa / Masuk Perusahaan)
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
     * Redirect setelah login: dashboard sesuai role.
     */
    protected function redirectTo(): string
    {
        return route(auth()->user()->dashboardRoute());
    }
}
