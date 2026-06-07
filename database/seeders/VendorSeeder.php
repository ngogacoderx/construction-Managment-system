<?php

namespace Database\Seeders;

use App\Models\Vendor;
use Illuminate\Database\Seeder;

class VendorSeeder extends Seeder
{
    public function run(): void
    {
        $vendors = [
            ['name' => 'ABC Steel Supplies', 'contact_person' => 'John Smith', 'email' => 'john@abcsteel.com', 'phone' => '555-0101', 'category' => 'Steel', 'status' => 'active'],
            ['name' => 'Premier Concrete Co', 'contact_person' => 'Sarah Johnson', 'email' => 'sarah@premierconcrete.com', 'phone' => '555-0102', 'category' => 'Concrete', 'status' => 'active'],
            ['name' => 'Elite Electrical', 'contact_person' => 'Mike Brown', 'email' => 'mike@eliteelectrical.com', 'phone' => '555-0103', 'category' => 'Electrical', 'status' => 'active'],
            ['name' => 'Quality Plumbing Inc', 'contact_person' => 'Lisa Davis', 'email' => 'lisa@qualityplumb.com', 'phone' => '555-0104', 'category' => 'Plumbing', 'status' => 'active'],
            ['name' => 'BuildRight Lumber', 'contact_person' => 'Tom Wilson', 'email' => 'tom@buildrightlumber.com', 'phone' => '555-0105', 'category' => 'Lumber', 'status' => 'active'],
            ['name' => 'HVAC Solutions', 'contact_person' => 'Amy Clark', 'email' => 'amy@hvacsolutions.com', 'phone' => '555-0106', 'category' => 'HVAC', 'status' => 'inactive'],
        ];

        foreach ($vendors as $vendor) {
            Vendor::firstOrCreate(['email' => $vendor['email']], $vendor);
        }
    }
}
