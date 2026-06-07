<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $manager = User::where('email', 'manager@construction.com')->first();

        if (!$manager) {
            return;
        }

        Project::firstOrCreate(
            ['name' => 'Downtown Office Building'],
            [
                'description' => 'Construction of a 50-story office building in downtown area',
                'manager_id' => $manager->id,
                'start_date' => Carbon::now()->subMonths(6),
                'end_date' => Carbon::now()->addMonths(12),
                'budget' => 50000000,
                'status' => 'active',
                'progress' => 35,
                'location' => '123 Main Street, Downtown',
            ]
        );

        Project::firstOrCreate(
            ['name' => 'Residential Complex'],
            [
                'description' => 'Development of a mixed-use residential complex with 200 units',
                'manager_id' => $manager->id,
                'start_date' => Carbon::now()->subMonths(3),
                'end_date' => Carbon::now()->addMonths(18),
                'budget' => 35000000,
                'status' => 'active',
                'progress' => 15,
                'location' => '456 Oak Avenue, Suburbs',
            ]
        );

        Project::firstOrCreate(
            ['name' => 'Highway Bridge Expansion'],
            [
                'description' => 'Expansion of existing highway bridge with additional lanes',
                'manager_id' => $manager->id,
                'start_date' => Carbon::now()->addMonths(2),
                'end_date' => Carbon::now()->addMonths(24),
                'budget' => 75000000,
                'status' => 'planning',
                'progress' => 0,
                'location' => 'Interstate 405, Mile Marker 45',
            ]
        );
    }
}
