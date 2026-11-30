<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Profil perusahaan (1-1 dengan users). Nama & email perusahaan disimpan di users.name/users.email.
     * Field dari Figma "Masuk Perusahaan" (11:107).
     */
    public function up(): void
    {
        Schema::create('perusahaan_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->text('address');
            $table->string('industry', 100);
            $table->string('nib', 50);
            $table->string('phone', 20);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perusahaan_profiles');
    }
};
