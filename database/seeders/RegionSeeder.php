<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Region;
use App\Models\Location;
use App\Models\User;

class RegionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $regions = [
            'North Kerala',
            'Central Kerala',
            'South Kerala',
        ];

        foreach ($regions as $regionName) {
            Region::firstOrCreate(['name' => $regionName]);
        }

        $allRegions = Region::all();
        
        $locations = Location::all();
        foreach ($locations as $location) {
            $location->region_id = $allRegions->random()->id;
            $location->save();
        }

        $users = User::all();
        foreach ($users as $user) {
            $user->region_id = $allRegions->random()->id;
            $user->save();
        }
    }
}
