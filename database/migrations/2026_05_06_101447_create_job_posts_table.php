<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Consolidated migration: job_posts table with ALL columns.
     * Sources merged: create_job_posts + add_user_id + add_benefits_and_working_time
     */
    public function up(): void
    {
        Schema::create('job_posts', function (Blueprint $table) {
            $table->id();
            // Employer who posted the job (user with role employer/both)
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->string('slug')->unique();
            $table->foreignId('category_id')->constrained('job_categories')->onDelete('cascade');

            // --- Content ---
            $table->text('description');
            $table->text('requirements')->nullable();
            $table->text('benefits')->nullable();

            // --- Company Info ---
            $table->string('company_name')->nullable();
            $table->string('company_logo')->nullable();

            // --- Location & Schedule ---
            $table->string('location')->nullable();
            $table->string('working_time')->nullable();
            $table->string('working_hours')->nullable();

            // --- Compensation ---
            $table->string('salary_range')->nullable();

            // --- Classification ---
            $table->enum('job_type', ['full-time', 'part-time', 'contract', 'freelance', 'internship'])->default('full-time');
            $table->string('experience_level')->nullable();
            $table->string('vacancies')->nullable();
            $table->enum('status', ['draft', 'published', 'expired', 'archived'])->default('draft');
            $table->boolean('is_featured')->default(false);
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_posts');
    }
};
