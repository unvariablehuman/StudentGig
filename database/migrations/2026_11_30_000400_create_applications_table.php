<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Lamaran mahasiswa ke lowongan. Satu mahasiswa hanya bisa melamar satu kali per lowongan.
     * Status: baru (mahasiswa melihat "Terkirim"), ditinjau, wawancara, shortlist.
     */
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_posting_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // akun mahasiswa
            $table->enum('status', ['baru', 'ditinjau', 'wawancara', 'shortlist'])->default('baru');
            $table->timestamps();

            $table->unique(['job_posting_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
