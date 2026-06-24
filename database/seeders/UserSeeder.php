<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash; // 👈 パスワードのハッシュ化に必要

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 要件：Test User / test@example.com / パスワードハッシュ化
        User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
        ]);
    }
}
