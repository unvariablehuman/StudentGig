<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'role',
        'password',
    ];

    public const ROLES = ['mahasiswa', 'perusahaan'];

    public function mahasiswaProfile(): HasOne
    {
        return $this->hasOne(MahasiswaProfile::class);
    }

    public function perusahaanProfile(): HasOne
    {
        return $this->hasOne(PerusahaanProfile::class);
    }

    public function jobPostings(): HasMany
    {
        return $this->hasMany(JobPosting::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function skills(): HasMany
    {
        return $this->hasMany(Skill::class)->orderBy('name');
    }

    public function experiences(): HasMany
    {
        return $this->hasMany(Experience::class)->orderByDesc('start_date');
    }

    public function initials(): string
    {
        return collect(explode(' ', $this->name))->filter()->take(2)
            ->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))->implode('');
    }

    public function profileCompleteness(): int
    {
        $profile = $this->mahasiswaProfile;

        $checklist = [
            filled($profile?->photo_path),
            filled($profile?->phone),
            filled($profile?->university),
            filled($profile?->major),
            filled($profile?->semester),
            filled($profile?->city),
            filled($profile?->bio),
            filled($profile?->portfolio_url),
            $this->skills()->exists(),
            $this->experiences()->exists(),
        ];

        return (int) round(count(array_filter($checklist)) / count($checklist) * 100);
    }

    public function dashboardRoute(): string
    {
        return $this->role === 'perusahaan' ? 'perusahaan.dashboard' : 'mahasiswa.dashboard';
    }

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
