<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "FIXING PROJECT IMAGES...\n\n";

// Get actual files in storage
$files = glob(storage_path('app/public/projects/*'));
$availableFiles = array_map('basename', $files);

echo "Available files in storage:\n";
foreach ($availableFiles as $file) {
    echo "  - $file\n";
}

echo "\n";

// Update projects
$projects = \App\Models\Project::all();
foreach ($projects as $index => $project) {
    if (isset($availableFiles[$index])) {
        $newPath = 'projects/' . $availableFiles[$index];
        echo "Updating '{$project->title}':\n";
        echo "  Old: {$project->image}\n";
        echo "  New: {$newPath}\n";

        $project->image = $newPath;
        $project->save();
        echo "  ✓ Updated!\n\n";
    }
}

echo "DONE!\n";
