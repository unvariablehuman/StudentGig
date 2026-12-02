<?php

namespace App\Policies;

use App\Models\JobPosting;
use App\Models\User;

/**
 * Otorisasi lowongan untuk HR. Didaftarkan otomatis (App\Models\JobPosting → App\Policies\JobPostingPolicy).
 * Lowongan perusahaan lain → 403 (Laravel melempar AuthorizationException).
 */
class JobPostingPolicy
{
    /** Hanya akun perusahaan yang boleh membuat lowongan. */
    public function create(User $user): bool
    {
        return $user->role === 'perusahaan';
    }

    /** Melihat pratinjau, mengubah, membuka/menutup: hanya pemilik lowongan. */
    public function update(User $user, JobPosting $jobPosting): bool
    {
        return $user->role === 'perusahaan' && $user->id === $jobPosting->user_id;
    }

    public function delete(User $user, JobPosting $jobPosting): bool
    {
        return $this->update($user, $jobPosting);
    }
}
