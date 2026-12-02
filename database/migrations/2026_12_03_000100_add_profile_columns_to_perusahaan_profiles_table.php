<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Data Profil Perusahaan (Figma 11:112). Nomor WhatsApp kontak memakai kolom phone yang sudah ada.
     */
    public function up(): void
    {
        Schema::table('perusahaan_profiles', function (Blueprint $table) {
            $table->string('logo_path')->nullable()->after('user_id');
            $table->enum('team_size', ['1-10', '11-50', '51-200', '200+'])->nullable()->after('industry');
            $table->string('city', 100)->nullable()->after('address');
            $table->text('description')->nullable()->after('nib');
            $table->string('website')->nullable()->after('description');
            $table->string('contact_email')->nullable()->after('website');
        });
    }

    public function down(): void
    {
        Schema::table('perusahaan_profiles', function (Blueprint $table) {
            $table->dropColumn(['logo_path', 'team_size', 'city', 'description', 'website', 'contact_email']);
        });
    }
};
