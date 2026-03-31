<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Region;

class RegionSeeder extends Seeder
{
    public function run(): void
    {
        $regions = [
            ['name' => 'Nairobi', 'description' => 'Nairobi Metropolitan Region'],
            ['name' => 'Central', 'description' => 'Central Kenya Region'],
            ['name' => 'Rift Valley', 'description' => 'Rift Valley Region'],
            ['name' => 'Western', 'description' => 'Western Kenya Region'],
            ['name' => 'Eastern', 'description' => 'Eastern Kenya Region'],
            ['name' => 'Coast', 'description' => 'Coastal Region'],
            ['name' => 'Nyanza', 'description' => 'Lake Victoria Region'],
        ];

        foreach ($regions as $region) {
            Region::create($region);
        }
    }
}
