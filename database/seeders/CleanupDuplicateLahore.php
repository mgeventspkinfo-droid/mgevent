<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\City;

class CleanupDuplicateLahore extends Seeder
{
    public function run()
    {
        $lahoreCities = City::where('name', 'Lahore')->get();

        echo "Found " . $lahoreCities->count() . " Lahore cities\n";

        if ($lahoreCities->count() > 1) {
            // Keep the one with the new image (cities/lahore.png)
            $cityToKeep = $lahoreCities->where('image', 'cities/lahore.png')->first();

            if ($cityToKeep) {
                // Delete all others
                City::where('name', 'Lahore')
                    ->where('id', '!=', $cityToKeep->id)
                    ->delete();

                echo "Deleted duplicate Lahore cities. Kept the one with new image.\n";
            } else {
                // If new image city not found, keep the last one and delete others
                $cityToKeep = $lahoreCities->last();
                City::where('name', 'Lahore')
                    ->where('id', '!=', $cityToKeep->id)
                    ->delete();

                echo "Deleted duplicate Lahore cities. Kept the most recent one.\n";
            }
        } else {
            echo "No duplicates found.\n";
        }
    }
}
