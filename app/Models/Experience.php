<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Experience extends Model
{
    use HasFactory;

    public const TYPES = [
        'organisasi' => 'Organisasi',
        'lomba' => 'Lomba',
        'kepanitiaan' => 'Kepanitiaan',
        'proyek' => 'Proyek',
        'kerja' => 'Kerja',
    ];

    protected $fillable = ['title', 'organization', 'type', 'location', 'start_date', 'end_date', 'description', 'link'];

    protected function casts(): array
    {
        return ['start_date' => 'date', 'end_date' => 'date'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    /**
     * Periode seperti di Figma:
     * "Februari 2026 – Sekarang", "Juli – September 2026", "Agustus 2025 – Januari 2026".
     */
    public function periodLabel(): string
    {
        $start = $this->start_date->translatedFormat('F Y');

        if (! $this->end_date) {
            return "{$start} – Sekarang";
        }

        if ($this->start_date->isSameMonth($this->end_date)) {
            return $start;
        }

        $from = $this->start_date->year === $this->end_date->year ? $this->start_date->translatedFormat('F') : $start;

        return "{$from} – {$this->end_date->translatedFormat('F Y')}";
    }

    /** "Organisasi · Februari 2026 – Sekarang" */
    public function metaLabel(): string
    {
        return $this->typeLabel().' · '.$this->periodLabel();
    }
}
