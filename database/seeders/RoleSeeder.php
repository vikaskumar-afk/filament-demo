<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Role::create([
            'role_name' => 'Admin',
            'slug' => 'admin',
            'is_active' => true,
        ]);

        \App\Models\Role::create([
            'role_name' => 'User',
            'slug' => 'user',
            'is_active' => true,
        ]);
    }
}
