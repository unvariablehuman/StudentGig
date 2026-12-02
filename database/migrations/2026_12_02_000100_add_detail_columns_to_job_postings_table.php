<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Isi Detail Lowongan (Figma 11:109).
     * responsibilities & requirements: satu poin per baris. skills: dipisah koma.
     */
    public function up(): void
    {
        Schema::table('job_postings', function (Blueprint $table) {
            $table->text('description')->nullable()->after('title');
            $table->text('responsibilities')->nullable()->after('description');
            $table->text('requirements')->nullable()->after('responsibilities');
            $table->string('skills')->nullable()->after('requirements');
            $table->string('hours_per_week', 50)->nullable()->after('salary_max');
        });
    }

    public function down(): void
    {
        Schema::table('job_postings', function (Blueprint $table) {
            $table->dropColumn(['description', 'responsibilities', 'requirements', 'skills', 'hours_per_week']);
        });
    }
};
