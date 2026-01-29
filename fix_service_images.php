<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "FIXING SERVICE IMAGES...\n\n";

// Get actual files in storage
$files = glob(storage_path('app/public/services/*'));
$availableFiles = array_map('basename', $files);

echo "Available files in storage/services:\n";
foreach ($availableFiles as $file) {
    echo "  - $file\n";
}

echo "\n";

// Update services
$services = \App\Models\Service::all();
foreach ($services as $index => $service) {
    if (isset($availableFiles[$index])) {
        $newPath = 'services/' . $availableFiles[$index];
        echo "Updating '{$service->title}':\n";
        echo "  Old: {$service->image}\n";
        echo "  New: {$newPath}\n";

        $service->image = $newPath;
        $service->save();
        echo "  ✓ Updated!\n\n";
    } else {
        echo "No image file available for '{$service->title}', setting to NULL\n";
        $service->image = null;
        $service->save();
        echo "  ✓ Cleared (will use icon)\n\n";
    }
}

echo "DONE!\n";
