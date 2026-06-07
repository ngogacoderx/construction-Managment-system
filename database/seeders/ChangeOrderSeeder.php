<?php

namespace Database\Seeders;

use App\Models\ChangeOrder;
use App\Models\Project;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ChangeOrderSeeder extends Seeder
{
    public function run(): void
    {
        $project = Project::first();
        if (!$project) return;

        $orders = [
            [
                'project_id' => $project->id,
                'title' => 'Additional parking structure',
                'description' => 'Client requested an additional 2-story parking structure on the north side.',
                'cost_change' => 2500000,
                'schedule_impact_days' => 45,
                'status' => 'approved',
                'requested_by' => 'Client',
                'approved_by' => 'Project Manager',
                'request_date' => Carbon::now()->subMonths(2),
                'approval_date' => Carbon::now()->subMonths(2)->addDays(10),
            ],
            [
                'project_id' => $project->id,
                'title' => 'Upgraded HVAC system',
                'description' => 'Replace specified HVAC units with higher efficiency models per energy code update.',
                'cost_change' => 450000,
                'schedule_impact_days' => 15,
                'status' => 'approved',
                'requested_by' => 'Engineer',
                'approved_by' => 'Project Manager',
                'request_date' => Carbon::now()->subDays(60),
                'approval_date' => Carbon::now()->subDays(55),
            ],
            [
                'project_id' => $project->id,
                'title' => 'Lobby design change',
                'description' => 'Revised lobby layout with additional marble finishing and water feature.',
                'cost_change' => 320000,
                'schedule_impact_days' => 20,
                'status' => 'pending',
                'requested_by' => 'Architect',
                'request_date' => Carbon::now()->subDays(5),
            ],
        ];

        foreach ($orders as $order) {
            ChangeOrder::create($order);
        }
    }
}
