<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Data profil mahasiswa (Figma Profil Mahasiswa 11:111 & Edit Profil 33:551).
     */
    public function up(): void
    {
        Schema::table('mahasiswa_profiles', function (Blueprint $table) {
            $table->string('photo_path')->nullable()->after('user_id');
            $table->string('university')->nullable()->after('phone');
            $table->string('major')->nullable()->after('university');
            $table->unsignedTinyInteger('semester')->nullable()->after('major');
            $table->string('city', 100)->nullable()->after('semester');
            $table->text('bio')->nullable()->after('city');
            $table->string('portfolio_url')->nullable()->after('bio');
        });
    }

    public function down(): void
    {
        Schema::table('mahasiswa_profiles', function (Blueprint $table) {
            $table->dropColumn(['photo_path', 'university', 'major', 'semester', 'city', 'bio', 'portfolio_url']);
        });
    }
};
