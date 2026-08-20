<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'putriayu@gmail.com'],
            [
                'name' => 'Putri Ayu',
                'password' => Hash::make('password123'),
                'role' => 'Admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'davidrizaldzikri@gmail.com'],
            [
                'name' => 'David Rizal Dzikri',
                'password' => Hash::make('password123'),
                'role' => 'Admin',
            ]
        );
    }
}
