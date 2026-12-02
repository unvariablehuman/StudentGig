<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Periode kompensasi yang dipilih HR di form Buat Lowongan (per jam / bulan / proyek).
     * Kosong = ditebak dari tipe (freelance → proyek, part-time → bulan), supaya data lama tetap tampil benar.
     */
    public function up(): void
    {
        Schema::table('job_postings', function (Blueprint $table) {
            $table->enum('salary_period', ['jam', 'bulan', 'proyek'])->nullable()->after('salary_max');
        });
    }

    public function down(): void
    {
        Schema::table('job_postings', function (Blueprint $table) {
            $table->dropColumn('salary_period');
        });
    }
};
