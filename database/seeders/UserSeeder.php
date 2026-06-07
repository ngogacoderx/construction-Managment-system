<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('name', 'admin')->first();
        $managerRole = Role::where('name', 'manager')->first();
        $supervisorRole = Role::where('name', 'supervisor')->first();

        User::firstOrCreate(
            ['email' => 'fredngoga09@gmail.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('__ngoga__45'),
                'role_id' => $adminRole?->id,
                'phone' => '+1-555-0100',
                'department' => 'Administration',
                'is_active' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'manager@construction.com'],
            [
                'name' => 'John Manager',
                'password' => Hash::make('password123'),
                'role_id' => $managerRole?->id,
                'phone' => '+1-555-0101',
                'department' => 'Project Management',
                'is_active' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'supervisor@construction.com'],
            [
                'name' => 'Jane Supervisor',
                'password' => Hash::make('password123'),
                'role_id' => $supervisorRole?->id,
                'phone' => '+1-555-0102',
                'department' => 'Site Supervision',
                'is_active' => true,
            ]
        );

        for ($i = 1; $i <= 5; $i++) {
            User::firstOrCreate(
                ['email' => "worker{$i}@construction.com"],
                [
                    'name' => "Worker {$i}",
                    'password' => Hash::make('password123'),
                    'role_id' => Role::where('name', 'worker')->first()?->id,
                    'phone' => "+1-555-0{$i}0{$i}",
                    'department' => 'Construction',
                    'is_active' => true,
                ]
            );
        }
    }
}
