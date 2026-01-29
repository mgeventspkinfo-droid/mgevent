<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'site_name' => 'MG Events',
            'phone' => '+92 300 1234567',
            'email' => 'info@mgevents.com',
            'address' => 'Plot 123, Block 4, Clifton, Karachi, Pakistan',
            'facebook' => 'https://facebook.com',
            'instagram' => 'https://instagram.com',
            'linkedin' => 'https://linkedin.com',
            'twitter' => 'https://twitter.com',
            'footer_text' => 'Making your events memorable with excellence and creativity.',
            'whatsapp' => '+923001234567',
        ];

        foreach ($settings as $key => $value) {
            Setting::set($key, $value);
        }
    }
}
