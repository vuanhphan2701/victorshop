<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use App\Models\AdminSession;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Admin::updateOrCreate(
            ['email' => 'pavu2701@gmail.com'],
            [
                'name' => 'Super Admin',
                'password_hash' => Hash::make('pavu2701@gmail.com'),
                'role' => 'super_admin',
                'is_active' => true,
            ]
        );

        AdminSession::updateOrCreate(
            ['admin_id' => $admin->id],
            [
                'refresh_token' => hash('sha256', Str::random(40)),
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Mozilla/5.0 Seeder',
                'is_trusted' => true,
                'expires_at' => now()->addDays(7),
            ]
        );

        $admin->activityLogs()->create([
            'severity' => 'low',
            'action_type' => 'auth',
            'action' => 'Admin account created or updated by seeder',
        ]);
    }
}
