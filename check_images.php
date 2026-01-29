<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== IMAGE PATH DIAGNOSTICS ===\n\n";

// Check Projects
echo "PROJECTS:\n";
$projects = \App\Models\Project::take(3)->get(['title', 'image']);
foreach ($projects as $project) {
    echo "  Title: {$project->title}\n";
    echo "  DB Path: {$project->image}\n";
    echo "  Storage::url(): " . \Illuminate\Support\Facades\Storage::url($project->image) . "\n";
    echo "  File exists: " . (file_exists(storage_path('app/public/' . $project->image)) ? 'YES' : 'NO') . "\n";
    echo "\n";
}

// Check Services
echo "\nSERVICES:\n";
$services = \App\Models\Service::take(3)->get(['title', 'image']);
foreach ($services as $service) {
    echo "  Title: {$service->title}\n";
    echo "  DB Path: {$service->image}\n";
    if ($service->image) {
        echo "  Storage::url(): " . \Illuminate\Support\Facades\Storage::url($service->image) . "\n";
        echo "  File exists: " . (file_exists(storage_path('app/public/' . $service->image)) ? 'YES' : 'NO') . "\n";
    }
    echo "\n";
}

// Check config
echo "\nCONFIG:\n";
echo "  APP_URL: " . env('APP_URL') . "\n";
echo "  FILESYSTEM_DISK: " . env('FILESYSTEM_DISK') . "\n";
echo "  Public disk URL: " . config('filesystems.disks.public.url') . "\n";

// Check symlink
echo "\nSTORAGE SYMLINK:\n";
$link = public_path('storage');
echo "  Link path: {$link}\n";
echo "  Exists: " . (file_exists($link) ? 'YES' : 'NO') . "\n";
echo "  Is link: " . (is_link($link) ? 'YES' : 'NO') . "\n";
if (is_link($link)) {
    echo "  Points to: " . readlink($link) . "\n";
}

echo "\n=== END DIAGNOSTICS ===\n";
