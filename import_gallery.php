<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Project;
use Illuminate\Support\Str;

// Source folder
$sourceFolder = 'C:\Users\MG EVENTS\Downloads\gallery';
$destinationFolder = public_path('storage/projects');

// Create destination folder if not exists
if (!file_exists($destinationFolder)) {
    mkdir($destinationFolder, 0755, true);
}

// Project data
$projects = [
    [
        'title' => 'Luxury Wedding Ceremony',
        'slug' => 'luxury-wedding-ceremony',
        'description' => 'A stunning luxury wedding ceremony with elegant decorations, beautiful floral arrangements, and premium stage setup. Complete event management from start to finish.',
        'category' => 'wedding',
        'location' => 'Karachi',
        'date' => '2024-12-15'
    ],
    [
        'title' => 'Corporate Conference Event',
        'slug' => 'corporate-conference-event',
        'description' => 'Professional corporate conference with state-of-the-art AV setup, stage design, and complete event coordination. Successful execution for 500+ attendees.',
        'category' => 'corporate',
        'location' => 'Lahore',
        'date' => '2024-11-20'
    ],
    [
        'title' => 'Grand Birthday Celebration',
        'slug' => 'grand-birthday-celebration',
        'description' => 'Memorable birthday party with themed decorations, entertainment, catering, and photography. A perfect celebration for all ages.',
        'category' => 'social',
        'location' => 'Islamabad',
        'date' => '2024-10-10'
    ]
];

// Get all images from source folder
$images = glob($sourceFolder . '/*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE);

if (empty($images)) {
    echo "❌ No images found in source folder: $sourceFolder\n";
    exit(1);
}

echo "Found " . count($images) . " images in source folder\n";
echo "Creating " . count($projects) . " projects\n\n";

foreach ($projects as $index => $projectData) {
    // Check if project already exists
    $existingProject = Project::where('slug', $projectData['slug'])->first();

    if ($existingProject) {
        echo "Project '{$projectData['title']}' already exists. Skipping...\n";
        continue;
    }

    // Get image for this project (if available)
    $imagePath = null;
    if (isset($images[$index])) {
        $sourceImage = $images[$index];
        $extension = pathinfo($sourceImage, PATHINFO_EXTENSION);
        $newFileName = $projectData['slug'] . '.' . $extension;
        $destinationPath = $destinationFolder . '/' . $newFileName;

        // Copy image
        if (copy($sourceImage, $destinationPath)) {
            $imagePath = 'projects/' . $newFileName;
            echo "✓ Copied image for '{$projectData['title']}'\n";
        }
    }

    // Create project
    $project = Project::create([
        'title' => $projectData['title'],
        'slug' => $projectData['slug'],
        'description' => $projectData['description'],
        'image' => $imagePath,
        'category' => $projectData['category'],
        'location' => $projectData['location'] ?? null,
        'event_date' => $projectData['date'] ?? null,
        'is_featured' => $index === 0 ? true : false, // First one is featured
    ]);

    echo "✓ Created project: {$projectData['title']}\n";
}

echo "\n✅ All projects created successfully!\n";
echo "Total projects in database: " . Project::count() . "\n";
