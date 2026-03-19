<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::updateOrCreate(
            ['email' => 'admin@burger.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('admin123'),
                'role' => 'admin',
            ]
        );

        \App\Models\User::updateOrCreate(
            ['email' => 'superadmin@burger.com'],
            [
                'name' => 'Superadmin',
                'password' => bcrypt('superadmin123'),
                'role' => 'superadmin',
            ]
        );

        \App\Models\User::updateOrCreate(
            ['email' => 'employee@burger.com'],
            [
                'name' => 'Employee',
                'password' => bcrypt('employee123'),
                'role' => 'employee',
            ]
        );
    }
}
