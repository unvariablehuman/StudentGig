<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Bidang lowongan untuk filter "Bidang" di Cari Lowongan (Figma 11:108).
     */
    public function up(): void
    {
        Schema::table('job_postings', function (Blueprint $table) {
            $table->enum('category', ['desain', 'teknologi', 'marketing'])->default('desain')->after('work_mode');
        });
    }

    public function down(): void
    {
        Schema::table('job_postings', function (Blueprint $table) {
            $table->dropColumn('category');
        });
    }
};
