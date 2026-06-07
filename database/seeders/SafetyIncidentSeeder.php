<?php

namespace Database\Seeders;

use App\Models\SafetyIncident;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class SafetyIncidentSeeder extends Seeder
{
    public function run(): void
    {
        $incidents = [
            [
                'title' => 'Slip on wet surface',
                'description' => 'Worker slipped on wet concrete floor near entrance. Minor bruising to elbow.',
                'incident_date' => Carbon::now()->subDays(45),
                'severity' => 'minor',
                'type' => 'Slip/Trip',
                'location' => 'Ground Floor Entrance',
                'reported_by' => 'Site Supervisor',
                'action_taken' => 'Area cleaned, warning signs posted. Worker returned to duty same day.',
                'status' => 'resolved',
            ],
            [
                'title' => 'Falling object near tower crane',
                'description' => 'A small wrench fell from 15th floor level. No injuries reported but near miss.',
                'incident_date' => Carbon::now()->subDays(20),
                'severity' => 'moderate',
                'type' => 'Near Miss',
                'location' => 'Tower Crane Zone A',
                'reported_by' => 'Crane Operator',
                'action_taken' => 'Tool tethering policy reinforced. Safety briefing conducted for all crew.',
                'status' => 'resolved',
            ],
            [
                'title' => 'Electrical shock from exposed wiring',
                'description' => 'Electrician received minor shock from exposed wiring on 8th floor panel.',
                'incident_date' => Carbon::now()->subDays(5),
                'severity' => 'severe',
                'type' => 'Electrical',
                'location' => '8th Floor Electrical Room',
                'reported_by' => 'Lead Electrician',
                'action_taken' => 'Power isolated, exposed wiring secured. Incident investigation underway.',
                'status' => 'investigating',
            ],
        ];

        foreach ($incidents as $incident) {
            SafetyIncident::create($incident);
        }
    }
}
