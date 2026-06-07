<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            ProjectSeeder::class,
            EquipmentSeeder::class,
            VendorSeeder::class,
            SafetyIncidentSeeder::class,
            ChangeOrderSeeder::class,
            DailyLogSeeder::class,
        ]);
    }
}
