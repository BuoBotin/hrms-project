<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@hrms.com',
            'password' => Hash::make('hRms@2025'),
        ]);

        User::create([
            'name' => 'Sarah HR',
            'email' => 'sarah.hr@hrms.com',
            'password' => Hash::make('hRms@2025'),
        ]);
    }
}
