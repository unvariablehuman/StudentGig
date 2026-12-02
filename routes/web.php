<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Mahasiswa\DashboardController as MahasiswaDashboardController;
use App\Http\Controllers\Mahasiswa\LowonganController;
use App\Http\Controllers\Perusahaan\DashboardController as PerusahaanDashboardController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::view('/', 'beranda')->name('beranda');

/*
| Autentikasi bawaan laravel/ui (login, register, logout).
| Reset password, konfirmasi password, dan verifikasi email dimatikan:
| tidak ada di Figma dan aplikasi belum mengirim email.
*/
Auth::routes(['reset' => false, 'confirm' => false, 'verify' => false]);

// Halaman untuk tamu. User yang sudah login diarahkan ke dashboard sesuai role.
Route::middleware('guest')->group(function () {
    Route::view('/pilih-peran', 'pilih-peran')->name('pilih-peran');

    // Form masuk/daftar per role (Figma: Masuk Mahasiswa 11:106, Masuk Perusahaan 11:107).
    Route::get('/masuk/{role}', [LoginController::class, 'showLoginForm'])
        ->whereIn('role', User::ROLES)->name('login.role');
    Route::get('/daftar/{role}', [RegisterController::class, 'showRegistrationForm'])
        ->whereIn('role', User::ROLES)->name('register.role');
});

Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/dashboard', MahasiswaDashboardController::class)->name('dashboard');
});

// Cari Lowongan (Figma 11:108), khusus mahasiswa.
Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/lowongan', [LowonganController::class, 'index'])->name('lowongan.index');
    Route::get('/lowongan/{jobPosting}', [LowonganController::class, 'show'])->name('lowongan.show');
    Route::post('/lowongan/{jobPosting}/lamar', [LowonganController::class, 'lamar'])->name('lowongan.lamar');
});

Route::middleware(['auth', 'role:perusahaan'])->prefix('perusahaan')->name('perusahaan.')->group(function () {
    Route::get('/dashboard', PerusahaanDashboardController::class)->name('dashboard');
});
