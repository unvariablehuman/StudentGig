<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerusahaanProfile extends Model
{
    protected $fillable = ['address', 'industry', 'nib', 'phone'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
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
