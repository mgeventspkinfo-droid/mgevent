<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

// Check current value
$service = DB::table('services')->where('slug', 'venue-management')->first();
echo "Current image path: " . ($service->image ?? 'NULL') . "\n";

// Update with correct path
DB::table('services')->where('slug', 'venue-management')->update([
    'image' => 'images/services/venue-management.jpg'
]);

echo "Updated to: images/services/venue-management.jpg\n";

// Verify
$service = DB::table('services')->where('slug', 'venue-management')->first();
echo "New image path: " . ($service->image ?? 'NULL') . "\n";
