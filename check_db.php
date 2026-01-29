<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "DATABASE PROJECTS:\n";
echo str_repeat("=", 80) . "\n";

$projects = \App\Models\Project::all(['id', 'title', 'image']);
foreach ($projects as $project) {
    echo "\nID: {$project->id}\n";
    echo "Title: {$project->title}\n";
    echo "Image Path (DB): {$project->image}\n";

    $fullPath = storage_path('app/public/' . $project->image);
    echo "Full Path: {$fullPath}\n";
    echo "File Exists: " . (file_exists($fullPath) ? 'YES ✓' : 'NO ✗') . "\n";

    if ($project->image) {
        $url = \Illuminate\Support\Facades\Storage::disk('public')->url($project->image);
        echo "Generated URL: {$url}\n";
    }
    echo str_repeat("-", 80) . "\n";
}
