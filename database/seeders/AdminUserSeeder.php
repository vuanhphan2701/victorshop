<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed the administrator user account from environment variables.
     */
    public function run(): void
    {
        $email = (string) env('ADMIN_EMAIL', 'admin@victorshop.vn');
        $password = (string) env('ADMIN_PASSWORD', '');
        $name = (string) env('ADMIN_NAME', 'VictorShop Admin');

        if ($email === '' || $password === '') {
            if ($this->command) {
                $this->command->warn('Bỏ qua tạo tài khoản Admin vì ADMIN_EMAIL hoặc ADMIN_PASSWORD chưa được cấu hình trong .env');
            }

            return;
        }

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'email_verified_at' => now(),
                'is_admin' => true,
            ]
        );
    }
}
