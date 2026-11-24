<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add avatar, skills, and bio fields to users table.
     * Sprint 1 — Worker Profile enhancement.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Profile avatar (stored path in public disk)
            $table->string('avatar')->nullable()->after('name');

            // Skills stored as JSON array e.g. ["Lái xe", "Bốc vác", "Nấu ăn"]
            $table->json('skills')->nullable()->after('cv_path');

            // Short bio / self-introduction
            $table->text('bio')->nullable()->after('skills');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['avatar', 'skills', 'bio']);
        });
    }
};
