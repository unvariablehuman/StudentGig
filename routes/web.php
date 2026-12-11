<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\Mahasiswa\DashboardController as MahasiswaDashboardController;
use App\Http\Controllers\Mahasiswa\ExperienceController;
use App\Http\Controllers\Mahasiswa\LamaranController;
use App\Http\Controllers\Mahasiswa\LowonganController;
use App\Http\Controllers\Mahasiswa\ProfilController;
use App\Http\Controllers\Mahasiswa\SkillController;
use App\Http\Controllers\Perusahaan\DashboardController as PerusahaanDashboardController;
use App\Http\Controllers\Perusahaan\LowonganController as PerusahaanLowonganController;
use App\Http\Controllers\Perusahaan\PelamarController;
use App\Http\Controllers\Perusahaan\ProfilController as PerusahaanProfilController;
use App\Http\Controllers\ProfilPerusahaanPublikController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', BerandaController::class)->name('beranda');

Auth::routes(['reset' => false, 'confirm' => false, 'verify' => false]);

Route::middleware('guest')->group(function () {
    Route::view('/pilih-peran', 'pilih-peran')->name('pilih-peran');

    Route::get('/masuk/{role}', [LoginController::class, 'showLoginForm'])
        ->whereIn('role', User::ROLES)->name('login.role');
    Route::get('/daftar/{role}', [RegisterController::class, 'showRegistrationForm'])
        ->whereIn('role', User::ROLES)->name('register.role');
});

Route::view('/pusat-bantuan', 'bantuan')->middleware('auth')->name('bantuan');

Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/dashboard', MahasiswaDashboardController::class)->name('dashboard');

    Route::get('/lamaran', [LamaranController::class, 'index'])->name('lamaran');
    Route::delete('/lamaran/{application}', [LamaranController::class, 'destroy'])->whereNumber('application')->name('lamaran.destroy');

    Route::get('/profil', [ProfilController::class, 'show'])->name('profil');
    Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');

    Route::get('/profil/keahlian', [SkillController::class, 'index'])->name('keahlian.index');
    Route::post('/profil/keahlian', [SkillController::class, 'store'])->name('keahlian.store');
    Route::get('/profil/keahlian/{skill}/edit', [SkillController::class, 'edit'])->whereNumber('skill')->name('keahlian.edit');
    Route::put('/profil/keahlian/{skill}', [SkillController::class, 'update'])->whereNumber('skill')->name('keahlian.update');
    Route::delete('/profil/keahlian/{skill}', [SkillController::class, 'destroy'])->whereNumber('skill')->name('keahlian.destroy');

    Route::get('/profil/pengalaman/tambah', [ExperienceController::class, 'create'])->name('pengalaman.create');
    Route::post('/profil/pengalaman', [ExperienceController::class, 'store'])->name('pengalaman.store');
    Route::get('/profil/pengalaman/{experience}/edit', [ExperienceController::class, 'edit'])->whereNumber('experience')->name('pengalaman.edit');
    Route::put('/profil/pengalaman/{experience}', [ExperienceController::class, 'update'])->whereNumber('experience')->name('pengalaman.update');
    Route::delete('/profil/pengalaman/{experience}', [ExperienceController::class, 'destroy'])->whereNumber('experience')->name('pengalaman.destroy');
});

Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/lowongan', [LowonganController::class, 'index'])->name('lowongan.index');
    Route::get('/lowongan/{jobPosting}', [LowonganController::class, 'show'])->name('lowongan.show');
    Route::post('/lowongan/{jobPosting}/lamar', [LowonganController::class, 'lamar'])->name('lowongan.lamar');

    Route::get('/perusahaan/{company}', ProfilPerusahaanPublikController::class)->whereNumber('company')->name('perusahaan.publik');
});

Route::middleware(['auth', 'role:perusahaan'])->prefix('perusahaan')->name('perusahaan.')->group(function () {
    Route::get('/dashboard', PerusahaanDashboardController::class)->name('dashboard');

    Route::get('/lowongan', [PerusahaanLowonganController::class, 'index'])->name('lowongan.index');
    Route::get('/lowongan/buat', [PerusahaanLowonganController::class, 'create'])->name('lowongan.create');
    Route::post('/lowongan', [PerusahaanLowonganController::class, 'store'])->name('lowongan.store');
    Route::get('/lowongan/{jobPosting}', [PerusahaanLowonganController::class, 'show'])->whereNumber('jobPosting')->name('lowongan.show');
    Route::get('/lowongan/{jobPosting}/edit', [PerusahaanLowonganController::class, 'edit'])->whereNumber('jobPosting')->name('lowongan.edit');
    Route::put('/lowongan/{jobPosting}', [PerusahaanLowonganController::class, 'update'])->whereNumber('jobPosting')->name('lowongan.update');
    Route::patch('/lowongan/{jobPosting}/status', [PerusahaanLowonganController::class, 'toggle'])->whereNumber('jobPosting')->name('lowongan.toggle');
    Route::delete('/lowongan/{jobPosting}', [PerusahaanLowonganController::class, 'destroy'])->whereNumber('jobPosting')->name('lowongan.destroy');

    Route::get('/pelamar', [PelamarController::class, 'index'])->name('pelamar.index');
    Route::get('/pelamar/{application}', [PelamarController::class, 'show'])->whereNumber('application')->name('pelamar.show');
    Route::patch('/pelamar/{application}/status', [PelamarController::class, 'updateStatus'])->whereNumber('application')->name('pelamar.status');

    Route::get('/profil', [PerusahaanProfilController::class, 'show'])->name('profil');
    Route::get('/profil/edit', [PerusahaanProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [PerusahaanProfilController::class, 'update'])->name('profil.update');
});
