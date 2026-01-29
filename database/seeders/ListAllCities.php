<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\City;

class ListAllCities extends Seeder
{
    public function run()
    {
        $cities = City::all();

        echo "Total cities in database: " . $cities->count() . "\n\n";

        foreach ($cities as $city) {
            echo "ID: {$city->id}\n";
            echo "Name: {$city->name}\n";
            echo "Image: {$city->image}\n";
            echo "Order: {$city->order}\n";
            echo "Active: " . ($city->is_active ? 'Yes' : 'No') . "\n";
            echo "-------------------\n";
        }
    }
}
