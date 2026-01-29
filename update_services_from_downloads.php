<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Service;
use Illuminate\Support\Str;

echo "UPDATING SERVICES DATA...\n";

// 1. Update existing "test" service
$test = Service::where('title', 'test')->first();
if ($test) {
    $test->update([
        'title' => 'Wedding Decor & Design',
        'slug' => Str::slug('Wedding Decor & Design'),
        'image' => 'services/wedding-decor-checklist-pride-maya-weddings.jpg',
        'description' => 'Professional wedding decoration and theme design services for your special day.'
    ]);
    echo "Updated 'test' to 'Wedding Decor & Design'\n";
}

// 2. Add Wedding Reception service
Service::updateOrCreate(
    ['slug' => 'wedding-reception'],
    [
        'title' => 'Wedding Reception',
        'image' => 'services/6.jpeg',
        'description' => 'Grand wedding reception planning and execution for a memorable celebration.',
        'icon' => 'fas fa-heart'
    ]
);
echo "Added 'Wedding Reception' service\n";

// 3. Add Corporate Events (just to have variety if needed, or use the mp4 for something)
// For now, let's keep it to these two as the mp4 won't work in img tags easily without frontend changes.

echo "DONE!\n";
