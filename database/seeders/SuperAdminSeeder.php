<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'superadmin@kampus.ac.id'],
            [
                'name' => 'Super Admin',
                'role' => 'super_admin',
                'password' => Hash::make('superadmin123'),
            ]
        );
    }
}
