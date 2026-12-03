<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerusahaanProfile extends Model
{
    public const TEAM_SIZES = [
        '1-10' => '1–10 orang',
        '11-50' => '11–50 orang',
        '51-200' => '51–200 orang',
        '200+' => 'Lebih dari 200 orang',
    ];

    protected $fillable = [
        'logo_path', 'address', 'city', 'industry', 'team_size', 'nib', 'phone',
        'description', 'website', 'contact_email',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** URL logo lewat public/storage, null → logo inisial. */
    /**
     * Profil dianggap lengkap kalau isian dari Edit profil yang dilihat mahasiswa sudah ada
     * (data registrasi seperti alamat, bidang, NIB, telepon sudah wajib sejak daftar).
     */
    public function isComplete(): bool
    {
        return filled($this->description) && filled($this->city) && filled($this->team_size);
    }

    public function logoUrl(): ?string
    {
        return $this->logo_path ? asset('storage/'.$this->logo_path) : null;
    }

    public function teamSizeLabel(): ?string
    {
        return self::TEAM_SIZES[$this->team_size] ?? null;
    }

    /** Website tanpa "https://" untuk ditampilkan. */
    public function websiteLabel(): ?string
    {
        return $this->website ? preg_replace('#^https?://(www\.)?#', '', rtrim($this->website, '/')) : null;
    }

    /** Email kontak resmi; kalau kosong pakai email akun perusahaan. */
    public function contactEmail(): string
    {
        return $this->contact_email ?: $this->user->email;
    }

    /** "Desain & teknologi · Jakarta" */
    public function taglineLabel(): ?string
    {
        $parts = array_filter([$this->industry, $this->city]);

        return $parts ? implode(' · ', $parts) : null;
    }

    /**
     * Nomor untuk wa.me: hanya angka, awalan 0 diganti kode negara 62.
     * Contoh: "+62 812-3456 7890" / "0812 3456 7890" → "6281234567890".
     */
    public function whatsappNumber(): ?string
    {
        $digits = preg_replace('/\D/', '', (string) $this->phone);

        if ($digits === '') {
            return null;
        }

        return str_starts_with($digits, '0') ? '62'.substr($digits, 1) : $digits;
    }
}
