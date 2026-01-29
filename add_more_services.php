<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Service;
use Illuminate\Support\Str;

echo "ADDING MORE SERVICES...\n";

// 3. Add Luxury Catering
Service::updateOrCreate(
    ['slug' => 'luxury-catering'],
    [
        'title' => 'Luxury Catering',
        'image' => 'services/1.jpeg',
        'description' => 'Exquisite catering services with a wide range of traditional and international cuisines.',
        'icon' => 'fas fa-utensils'
    ]
);
echo "Added 'Luxury Catering' service\n";

// 4. Add Theme Design & Construction
Service::updateOrCreate(
    ['slug' => 'theme-design-construction'],
    [
        'title' => 'Theme Design & Construction',
        'image' => 'services/wedding-decor-set-1366x768.gif',
        'description' => 'Creative and custom theme construction and setup for high-end events.',
        'icon' => 'fas fa-paint-brush'
    ]
);
echo "Added 'Theme Design & Construction' service\n";

echo "DONE!\n";
