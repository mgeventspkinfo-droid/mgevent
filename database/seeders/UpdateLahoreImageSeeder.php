<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\City;

class UpdateLahoreImageSeeder extends Seeder
{
    public function run()
    {
        $city = City::where('name', 'Lahore')->first();

        if ($city) {
            $city->update([
                'image' => 'cities/lahore.png'
            ]);
            echo "Lahore city image updated successfully!\n";
        } else {
            echo "Lahore city not found in database.\n";
        }
    }
}
