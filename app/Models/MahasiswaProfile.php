<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MahasiswaProfile extends Model
{
    protected $fillable = ['phone', 'photo_path', 'university', 'major', 'semester', 'city', 'bio', 'portfolio_url'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * URL foto profil lewat symlink public/storage (php artisan storage:link), null kalau belum ada → avatar inisial.
     * Pakai asset() supaya mengikuti alamat yang sedang dibuka (mis. 127.0.0.1:8000), bukan APP_URL.
     */
    public function photoUrl(): ?string
    {
        return $this->photo_path ? asset('storage/'.$this->photo_path) : null;
    }

    /** Baris ringkas di profil: "Mahasiswa DKV · Universitas Negeri Jakarta · Semester 6". */
    public function educationLabel(): ?string
    {
        $parts = array_filter([
            $this->major ? "Mahasiswa {$this->major}" : null,
            $this->university,
            $this->semester ? "Semester {$this->semester}" : null,
        ]);

        return $parts ? implode(' · ', $parts) : null;
    }

    /** Tautan portofolio tanpa "https://" untuk ditampilkan. */
    public function portfolioLabel(): ?string
    {
        return $this->portfolio_url ? preg_replace('#^https?://(www\.)?#', '', rtrim($this->portfolio_url, '/')) : null;
    }
}
