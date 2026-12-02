<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Alur status lamaran lengkap: baru (Terkirim) → ditinjau → shortlist → wawancara → diterima / tidak_lanjut.
     * Menambah dua status akhir ke kolom enum applications.status.
     */
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->enum('status', ['baru', 'ditinjau', 'shortlist', 'wawancara', 'diterima', 'tidak_lanjut'])->default('baru')->change();
        });
    }

    public function down(): void
    {
        // Status akhir dikembalikan ke status terakhir yang masih ada sebelum kolom dipersempit.
        DB::table('applications')->whereIn('status', ['diterima', 'tidak_lanjut'])->update(['status' => 'wawancara']);

        Schema::table('applications', function (Blueprint $table) {
            $table->enum('status', ['baru', 'ditinjau', 'wawancara', 'shortlist'])->default('baru')->change();
        });
    }
};
