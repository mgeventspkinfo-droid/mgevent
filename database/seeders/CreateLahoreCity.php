<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\City;

class CreateLahoreCity extends Seeder
{
    public function run()
    {
        City::updateOrCreate(
            ['name' => 'Lahore'],
            [
                'description' => '2nd branch',
                'office_type' => 'Branch Office',
                'events_completed' => 3,
                'features' => json_encode([
                    'Professional Event Planning',
                    'Premium Venues',
                    'Expert Team'
                ]),
                'image' => 'cities/lahore.png',
                'order' => 2,
                'is_active' => true
            ]
        );

        echo "Lahore city created/updated successfully!\n";
    }
}
