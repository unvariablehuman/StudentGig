<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Skill extends Model
{
    use HasFactory;

    /** Saran keahlian di halaman Tambah Keahlian (Figma 96:792). Mahasiswa juga bisa menulis keahlian lain. */
    public const SUGGESTIONS = [
        'Figma', 'UI/UX Design', 'UX Research', 'Adobe Illustrator', 'Photoshop', 'Motion Design',
        'HTML & CSS', 'Laravel', 'Copywriting', 'Public Speaking', 'Project Management', 'Social Media',
    ];

    protected $fillable = ['name'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
