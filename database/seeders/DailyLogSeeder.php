<?php

namespace Database\Seeders;

use App\Models\DailyLog;
use App\Models\Project;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DailyLogSeeder extends Seeder
{
    public function run(): void
    {
        $project = Project::first();
        $user = User::where('email', 'supervisor@construction.com')->first();

        if (!$project || !$user) return;

        $logs = [
            [
                'project_id' => $project->id,
                'log_date' => Carbon::now()->subDays(3),
                'created_by' => $user->id,
                'weather_conditions' => 'Sunny, 75°F, light breeze',
                'workers_on_site' => 42,
                'work_description' => 'Continued steel frame erection on floors 8-10. Concrete pouring for 7th floor slab completed. Electrical conduit installation on floors 4-5.',
                'equipment_used' => 'Tower crane, concrete pump, 2 forklifts',
                'materials_received' => 'Steel beams (20 tons), concrete (15 cubic yards)',
                'issues_notes' => 'Brief delay due to concrete truck late arrival (30 min). No safety incidents.',
                'plans_for_tomorrow' => 'Continue steel erection. Start curtain wall installation on floor 3. HVAC rough-in on floor 6.',
            ],
            [
                'project_id' => $project->id,
                'log_date' => Carbon::now()->subDays(2),
                'created_by' => $user->id,
                'weather_conditions' => 'Partly cloudy, 70°F',
                'workers_on_site' => 48,
                'work_description' => 'Steel frame erection completed through floor 10. Curtain wall installation began on floor 3. Mechanical room piping on floor 1.',
                'equipment_used' => 'Tower crane, 2 forklifts, scissor lift',
                'materials_received' => 'Curtain wall panels (50 units), piping materials',
                'issues_notes' => 'Minor equipment malfunction with scissor lift - repaired on site.',
                'plans_for_tomorrow' => 'Complete floor 10 steel. Continue curtain wall. Start drywall on floors 1-2.',
            ],
            [
                'project_id' => $project->id,
                'log_date' => Carbon::now()->subDay(),
                'created_by' => $user->id,
                'weather_conditions' => 'Rain in morning, clearing by noon, 68°F',
                'workers_on_site' => 35,
                'work_description' => 'Limited outdoor work due to morning rain. Indoor electrical and plumbing continued on floors 3-5. Safety inspection conducted.',
                'equipment_used' => 'Forklift, scissor lift',
                'materials_received' => 'Drywall sheets (500 units), insulation materials',
                'issues_notes' => 'Rain delayed outdoor work by 3 hours. All safety protocols followed.',
                'plans_for_tomorrow' => 'Resume all activities. Catch up on steel work. Continue drywall installation.',
            ],
        ];

        foreach ($logs as $log) {
            DailyLog::create($log);
        }
    }
}
