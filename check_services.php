<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "SERVICES IMAGE CHECK:\n";
echo str_repeat("=", 80) . "\n";

$services = \App\Models\Service::all(['id', 'title', 'image', 'icon']);
foreach ($services as $service) {
    echo "\nID: {$service->id}\n";
    echo "Title: {$service->title}\n";
    echo "Image Path (DB): {$service->image}\n";
    echo "Icon: {$service->icon}\n";

    if ($service->image) {
        $fullPath = storage_path('app/public/' . $service->image);
        echo "Full Path: {$fullPath}\n";
        echo "File Exists: " . (file_exists($fullPath) ? 'YES ✓' : 'NO ✗') . "\n";

        $url = \Illuminate\Support\Facades\Storage::disk('public')->url($service->image);
        echo "Generated URL: {$url}\n";
    } else {
        echo "No image - will show icon instead\n";
    }
    echo str_repeat("-", 80) . "\n";
}
