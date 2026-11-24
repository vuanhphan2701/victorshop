<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // First, handle any existing users with 'pending_verification' status
        DB::table('users')->where('status', 'pending_verification')->update(['status' => 'active']);

        // Then modify the enum column
        DB::statement("ALTER TABLE users MODIFY COLUMN status ENUM('active', 'banned', 'suspended') NOT NULL DEFAULT 'active'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN status ENUM('active', 'banned', 'pending_verification', 'suspended') NOT NULL DEFAULT 'active'");
    }
};
