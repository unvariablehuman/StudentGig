<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\User;

/**
 * Lamaran dari sisi HR: hanya perusahaan pemilik lowongan yang boleh melihat lamaran
 * (dan profil pelamarnya) serta mengubah statusnya. Profil mahasiswa tidak bisa dibuka
 * perusahaan lain, karena satu-satunya jalan ke profil pelamar adalah lewat lamaran ini.
 */
class ApplicationPolicy
{
    public function view(User $user, Application $application): bool
    {
        return $user->role === 'perusahaan'
            && $application->jobPosting()->where('user_id', $user->id)->exists();
    }

    public function update(User $user, Application $application): bool
    {
        return $this->view($user, $application);
    }
}
