<?php

namespace App\Policies;

use App\Models\PerusahaanProfile;
use App\Models\User;

/**
 * Otorisasi Profil Perusahaan.
 * - view   : semua pengguna yang login (mahasiswa melihat profil publik perusahaan).
 * - update : hanya akun perusahaan pemilik profil tersebut.
 * Didaftarkan otomatis oleh Laravel (nama model + "Policy" di app/Policies).
 */
class PerusahaanProfilePolicy
{
    public function view(User $user, PerusahaanProfile $profile): bool
    {
        return true;
    }

    public function update(User $user, PerusahaanProfile $profile): bool
    {
        return $user->role === 'perusahaan' && $user->id === $profile->user_id;
    }
}
