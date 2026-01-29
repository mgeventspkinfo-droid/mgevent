<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Project;
use Illuminate\Support\Str;

echo "UPDATING PORTFOLIO DATA...\n";

// Clear existing sample projects if they are just placeholders
Project::truncate();

$images = [
    'Thuyen-Giay-Wedding-Event-Planner.jpg',
    '059f06a98b05c868e3c2b589938975ca.jpg',
    '3cb30c8b4c1b046929c12fa4438fef07.jpg',
    '4492dc71d1dd0c36a4fa66ad5e9039c8.jpg',
    '534296a237b412467cb2a260c8b67301.jpg',
    '577a1271b9daebccea99feb87f2f1ab2.jpg',
    '59a4fbe48b6d83d63f251d9158510b9e.jpg',
    '6bd05e85477e1de00d848b67e75710ec.jpg'
];

$titles = [
    'Luxury Wedding Stage',
    'Corporate Gala Night',
    'Outdoor Nikkah Setup',
    'Grand Reception Decor',
    'Mehndi Night Lights',
    'Birthday Celebration Theme',
    'Bridal Shower Decor',
    'Engagement Ceremony'
];

$categories = [
    'Wedding',
    'Corporate',
    'Religious',
    'Wedding',
    'Pre-Wedding',
    'Social',
    'Pre-Wedding',
    'Wedding'
];

foreach ($images as $index => $image) {
    Project::create([
        'title' => $titles[$index],
        'slug' => Str::slug($titles[$index]) . '-' . $index,
        'image' => 'projects/' . $image,
        'category' => $categories[$index],
        'description' => 'A stunning display of our professional event management and decoration services.'
    ]);
}

echo "DONE! Added 8 high-quality portfolio items.\n";
