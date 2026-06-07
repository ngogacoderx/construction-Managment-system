<?php

namespace Database\Seeders;

use App\Models\Equipment;
use App\Models\Project;
use Illuminate\Database\Seeder;

class EquipmentSeeder extends Seeder
{
    public function run(): void
    {
        $project = Project::first();

        $items = [
            ['name' => 'Tower Crane', 'type' => 'Crane', 'model' => 'TC-5000', 'serial_number' => 'CRN-001', 'status' => 'in_use', 'quantity' => 1, 'purchase_cost' => 1200000, 'purchase_date' => '2025-01-15', 'notes' => 'Main tower crane for high-rise work'],
            ['name' => 'Excavator CAT 320', 'type' => 'Excavator', 'model' => 'CAT 320', 'serial_number' => 'EXC-002', 'status' => 'available', 'quantity' => 2, 'purchase_cost' => 350000, 'purchase_date' => '2025-03-01'],
            ['name' => 'Concrete Mixer', 'type' => 'Mixer', 'model' => 'CM-2000', 'serial_number' => 'MIX-003', 'status' => 'in_use', 'quantity' => 3, 'purchase_cost' => 85000, 'purchase_date' => '2025-02-20'],
            ['name' => 'Bulldozer D6', 'type' => 'Bulldozer', 'model' => 'D6 XE', 'serial_number' => 'BLD-004', 'status' => 'maintenance', 'quantity' => 1, 'purchase_cost' => 550000, 'purchase_date' => '2024-11-10', 'notes' => 'Scheduled for engine overhaul'],
            ['name' => 'Forklift', 'type' => 'Material Handler', 'model' => 'FL-50', 'serial_number' => 'FRK-005', 'status' => 'available', 'quantity' => 2, 'purchase_cost' => 95000, 'purchase_date' => '2025-04-05'],
            ['name' => 'Compressor', 'type' => 'Air Compressor', 'model' => 'AC-100', 'serial_number' => 'CMP-006', 'status' => 'available', 'quantity' => 4, 'purchase_cost' => 25000, 'purchase_date' => '2025-05-01'],
        ];

        foreach ($items as $item) {
            $item['project_id'] = $project?->id;
            Equipment::firstOrCreate(['serial_number' => $item['serial_number']], $item);
        }
    }
}
