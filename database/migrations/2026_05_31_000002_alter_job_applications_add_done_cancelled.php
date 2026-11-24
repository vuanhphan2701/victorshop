<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Add 'done' and 'cancelled' to job_applications status enum.
     * Sprint 1 — Application Workflow completion.
     *
     * MySQL does not support ADD TO ENUM via Blueprint directly,
     * so we use a raw DB statement.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE job_applications MODIFY COLUMN status ENUM('pending','reviewed','accepted','rejected','done','cancelled') NOT NULL DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE job_applications MODIFY COLUMN status ENUM('pending','reviewed','accepted','rejected') NOT NULL DEFAULT 'pending'");
    }
};
