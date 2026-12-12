<?php

namespace Database\Seeders;

use App\Models\Location;
use App\Models\LocationAvailability;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class LocationAvailabilitySeeder extends Seeder
{
    public function run(): void
    {
        foreach (Location::all() as $location) {
            for ($i = 0; $i < 90; $i++) {
                LocationAvailability::firstOrCreate(
                    [
                        'location_id' => $location->id,
                        'date' => Carbon::today()->addDays($i)->toDateString(),
                    ],
                    [
                        'available_slots' => $location->total_slots ?? 1,
                    ]
                );
            }
        }
    }
}
