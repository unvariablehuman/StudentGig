<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JobPosting extends Model
{
    use HasFactory;

    public const TYPES = ['part-time' => 'Part-time', 'freelance' => 'Freelance'];

    public const WORK_MODES = ['remote' => 'Remote', 'hybrid' => 'Hybrid', 'on-site' => 'On-site'];

    public const CATEGORIES = ['desain' => 'Desain & kreatif', 'teknologi' => 'Teknologi', 'marketing' => 'Marketing'];

    public const SALARY_PERIODS = ['jam' => 'per jam', 'bulan' => 'per bulan', 'proyek' => 'per proyek'];

    public const STATUSES = ['dibuka' => 'Dibuka', 'ditutup' => 'Ditutup'];

    protected $fillable = [
        'title', 'description', 'responsibilities', 'requirements', 'skills',
        'type', 'work_mode', 'category', 'location', 'salary_min', 'salary_max', 'salary_period', 'hours_per_week', 'status',
    ];

    /** Poin "Yang akan kamu kerjakan" (satu poin per baris). */
    public function responsibilityList(): array
    {
        return self::lines($this->responsibilities);
    }

    /** Poin "Kamu cocok jika..." (satu poin per baris). */
    public function requirementList(): array
    {
        return self::lines($this->requirements);
    }

    /** Keahlian yang dibutuhkan (dipisah koma). */
    public function skillList(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $this->skills))));
    }

    public function isOpen(): bool
    {
        return $this->status === 'dibuka';
    }

    private static function lines(?string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $text))));
    }

    /** Akun perusahaan pemilik lowongan. */
    public function company(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    public function workModeLabel(): string
    {
        return self::WORK_MODES[$this->work_mode] ?? $this->work_mode;
    }

    /**
     * Format gaji seperti di Figma: "Rp2,5–4 juta / bulan", "Rp750 ribu–1,5 juta / proyek".
     * Freelance dibayar per proyek, part-time per bulan.
     */
    public function salaryLabel(): ?string
    {
        if (! $this->salary_min && ! $this->salary_max) {
            return null;
        }

        // Periode pilihan HR; data lama tanpa periode → ditebak dari tipe.
        $period = $this->salary_period ?: ($this->type === 'freelance' ? 'proyek' : 'bulan');
        $min = $this->salary_min ? self::rupiahShort($this->salary_min) : null;
        $max = $this->salary_max ? self::rupiahShort($this->salary_max) : null;

        // "2,5 juta" & "4 juta" → "2,5–4 juta" (satuan sama cukup ditulis sekali).
        if ($min && $max) {
            [$minNum, $minUnit] = explode(' ', $min);
            $range = str_ends_with($max, $minUnit) ? "{$minNum}–{$max}" : "{$min}–{$max}";
        } else {
            $range = $min ?? $max;
        }

        return "Rp{$range} / {$period}";
    }

    private static function rupiahShort(int $amount): string
    {
        [$value, $unit] = $amount >= 1_000_000 ? [$amount / 1_000_000, 'juta'] : [$amount / 1_000, 'ribu'];

        return rtrim(rtrim(number_format($value, 1, ',', '.'), '0'), ',')." {$unit}";
    }
}
