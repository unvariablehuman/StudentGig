<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Application extends Model
{
    use HasFactory;

    /**
     * Alur status: baru → ditinjau → shortlist → wawancara → diterima / tidak_lanjut.
     * Label beda per sisi hanya untuk "baru": HR melihat "Baru", mahasiswa melihat "Terkirim".
     */
    public const STATUSES = ['baru', 'ditinjau', 'shortlist', 'wawancara', 'diterima', 'tidak_lanjut'];

    /** Label untuk HR (Kelola Pelamar). */
    public const LABELS_PERUSAHAAN = [
        'baru' => 'Baru',
        'ditinjau' => 'Ditinjau',
        'shortlist' => 'Shortlist',
        'wawancara' => 'Wawancara',
        'diterima' => 'Diterima',
        'tidak_lanjut' => 'Tidak lanjut',
    ];

    /** Label untuk mahasiswa (Lamaran saya, Dashboard). */
    public const LABELS_MAHASISWA = ['baru' => 'Terkirim'] + self::LABELS_PERUSAHAAN;

    /** Status akhir: perubahan ke status ini perlu dikonfirmasi HR dulu. */
    public const FINAL_STATUSES = ['diterima', 'tidak_lanjut'];

    protected $fillable = ['job_posting_id', 'user_id', 'status'];

    public static function labels(string $side = 'perusahaan'): array
    {
        return $side === 'mahasiswa' ? self::LABELS_MAHASISWA : self::LABELS_PERUSAHAAN;
    }

    public function statusLabel(string $side = 'perusahaan'): string
    {
        return self::labels($side)[$this->status] ?? $this->status;
    }

    /** Pesan konfirmasi per status akhir, untuk data-confirm-values di form ubah status. */
    public function statusConfirmations(): array
    {
        $name = $this->student->name;

        return collect(self::FINAL_STATUSES)
            ->reject(fn ($status) => $status === $this->status)
            ->mapWithKeys(fn ($status) => [$status => "Ubah status {$name} menjadi ".self::LABELS_PERUSAHAAN[$status].'? Mahasiswa akan melihat perubahan ini.'])
            ->all();
    }

    public function jobPosting(): BelongsTo
    {
        return $this->belongsTo(JobPosting::class);
    }

    /** Akun mahasiswa pelamar. */
    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
