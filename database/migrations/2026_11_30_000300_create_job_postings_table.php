<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Lowongan. Nama tabel job_postings (bukan "jobs") karena "jobs" sudah dipakai antrean Laravel.
     * Kolom detail (deskripsi, tugas, syarat, keahlian, jam kerja) ditambahkan saat halaman
     * Buat Lowongan (Figma 11:114) dibuat.
     */
    public function up(): void
    {
        Schema::create('job_postings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // akun perusahaan
            $table->string('title');
            $table->enum('type', ['part-time', 'freelance']);
            $table->enum('work_mode', ['remote', 'hybrid', 'on-site']);
            $table->string('location', 100);
            $table->unsignedInteger('salary_min')->nullable();
            $table->unsignedInteger('salary_max')->nullable();
            $table->enum('status', ['dibuka', 'ditutup'])->default('dibuka');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_postings');
    }
};
