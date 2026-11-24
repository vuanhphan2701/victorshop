<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Consolidated migration: users table with ALL columns.
     * Sources merged: create_users + account_lock_fields + otp_fields + user_management_fields
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();

            // --- Role & Status ---
            $table->enum('role', ['worker', 'employer', 'both'])->default('worker');
            $table->enum('status', ['active', 'banned', 'suspended'])->default('active');

            // --- Contact & Location ---
            $table->string('phone')->nullable();
            $table->string('city')->nullable();
            $table->string('province')->nullable();
            $table->string('zalo_id')->nullable();

            // --- Profile & KYC ---
            $table->decimal('rating', 3, 2)->default(0.00);
            $table->boolean('is_verified')->default(false);
            $table->string('identity_card_number')->nullable();
            $table->string('identity_card_front')->nullable();
            $table->string('identity_card_back')->nullable();
            $table->string('cv_path')->nullable();

            // --- Admin Management ---
            $table->text('rejection_reason')->nullable();
            $table->timestamp('banned_at')->nullable();
            $table->timestamp('suspended_until')->nullable();

            // --- Email Verification ---
            $table->timestamp('email_verified_at')->nullable();
            $table->string('email_verification_otp', 10)->nullable();
            $table->timestamp('email_verification_otp_expires_at')->nullable();

            // --- Auth ---
            $table->string('password');
            $table->integer('failed_login_attempts')->default(0);
            $table->timestamp('locked_until')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
