<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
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

    /** Lowongan milik akun perusahaan. */
    public function jobPostings(): HasMany
    {
        return $this->hasMany(JobPosting::class);
    }

    /** Lamaran yang dikirim akun mahasiswa. */
    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    /** Keahlian akun mahasiswa. */
    public function skills(): HasMany
    {
        return $this->hasMany(Skill::class)->orderBy('name');
    }

    /** Pengalaman akun mahasiswa, terbaru dulu. */
    public function experiences(): HasMany
    {
        return $this->hasMany(Experience::class)->orderByDesc('start_date');
    }

    /** Inisial untuk avatar, mis. "Jane Doe" → "JD". */
    public function initials(): string
    {
        return collect(explode(' ', $this->name))->filter()->take(2)
            ->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))->implode('');
    }

    /**
     * Kelengkapan profil mahasiswa (0–100) dari data asli: foto, telepon, universitas, program studi,
     * semester, domisili, tentang saya, tautan portofolio, minimal 1 keahlian, minimal 1 pengalaman.
     */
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

    /**
     * Nama route dashboard sesuai role, dipakai untuk redirect setelah login/register.
     */
    public function dashboardRoute(): string
    {
        return $this->role === 'perusahaan' ? 'perusahaan.dashboard' : 'mahasiswa.dashboard';
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
