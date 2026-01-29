<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Service;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

// Source folder
$sourceFolder = 'C:\Users\MG EVENTS\Downloads\mg.pics';
$destinationFolder = public_path('images/services');

// Create destination folder if not exists
if (!file_exists($destinationFolder)) {
    mkdir($destinationFolder, 0755, true);
}

// Service data with proper titles and descriptions
$services = [
    [
        'title' => 'Wedding Planning',
        'slug' => 'wedding-planning',
        'description' => 'Create your dream wedding with our comprehensive planning services. From venue selection to decoration, we handle every detail.',
        'icon' => 'fas fa-heart',
        'category' => 'wedding'
    ],
    [
        'title' => 'Corporate Events',
        'slug' => 'corporate-events',
        'description' => 'Professional corporate event management for conferences, seminars, product launches, and team building activities.',
        'icon' => 'fas fa-briefcase',
        'category' => 'corporate'
    ],
    [
        'title' => 'Birthday Parties',
        'slug' => 'birthday-parties',
        'description' => 'Memorable birthday celebrations for all ages. Themed parties, decorations, entertainment, and catering.',
        'icon' => 'fas fa-birthday-cake',
        'category' => 'social'
    ],
    [
        'title' => 'Catering Services',
        'slug' => 'catering-services',
        'description' => 'Delicious food and beverage services for all types of events. Customized menus to suit your preferences.',
        'icon' => 'fas fa-utensils',
        'category' => 'catering'
    ],
    [
        'title' => 'Event Decoration',
        'slug' => 'event-decoration',
        'description' => 'Stunning decorations that transform venues. Floral arrangements, lighting, and themed setups.',
        'icon' => 'fas fa-palette',
        'category' => 'decoration'
    ],
    [
        'title' => 'Stage & Sound Setup',
        'slug' => 'stage-sound-setup',
        'description' => 'Professional stage design, sound systems, and lighting for concerts, performances, and presentations.',
        'icon' => 'fas fa-music',
        'category' => 'technical'
    ],
    [
        'title' => 'Photography & Videography',
        'slug' => 'photography-videography',
        'description' => 'Capture every precious moment with our professional photography and videography services.',
        'icon' => 'fas fa-camera',
        'category' => 'media'
    ],
    [
        'title' => 'Venue Management',
        'slug' => 'venue-management',
        'description' => 'Complete venue booking and management services. We help you find and setup the perfect location.',
        'icon' => 'fas fa-building',
        'category' => 'venue'
    ],
    [
        'title' => 'Entertainment Services',
        'slug' => 'entertainment-services',
        'description' => 'Live music, DJs, performers, and entertainment options to make your event unforgettable.',
        'icon' => 'fas fa-star',
        'category' => 'entertainment'
    ],
    [
        'title' => 'Mehndi & Henna',
        'slug' => 'mehndi-henna',
        'description' => 'Traditional mehndi ceremonies with professional henna artists and beautiful decorations.',
        'icon' => 'fas fa-hand-sparkles',
        'category' => 'wedding'
    ],
    [
        'title' => 'Engagement Ceremonies',
        'slug' => 'engagement-ceremonies',
        'description' => 'Elegant engagement ceremony planning with beautiful setups and memorable experiences.',
        'icon' => 'fas fa-ring',
        'category' => 'wedding'
    ],
    [
        'title' => 'Conference Management',
        'slug' => 'conference-management',
        'description' => 'End-to-end conference management including registration, AV setup, and logistics.',
        'icon' => 'fas fa-users',
        'category' => 'corporate'
    ],
    [
        'title' => 'Product Launch Events',
        'slug' => 'product-launch-events',
        'description' => 'Impactful product launch events that create buzz and engage your target audience.',
        'icon' => 'fas fa-rocket',
        'category' => 'corporate'
    ]
];

// Get all images from source folder
$images = glob($sourceFolder . '/*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE);

echo "Found " . count($images) . " images in source folder\n";
echo "Creating " . count($services) . " services\n\n";

foreach ($services as $index => $serviceData) {
    // Check if service already exists
    $existingService = Service::where('slug', $serviceData['slug'])->first();

    if ($existingService) {
        echo "Service '{$serviceData['title']}' already exists. Skipping...\n";
        continue;
    }

    // Get image for this service (if available)
    $imagePath = null;
    if (isset($images[$index])) {
        $sourceImage = $images[$index];
        $extension = pathinfo($sourceImage, PATHINFO_EXTENSION);
        $newFileName = $serviceData['slug'] . '.' . $extension;
        $destinationPath = $destinationFolder . '/' . $newFileName;

        // Copy image
        if (copy($sourceImage, $destinationPath)) {
            $imagePath = 'images/services/' . $newFileName;
            echo "✓ Copied image for '{$serviceData['title']}'\n";
        }
    }

    // Create service
    $service = Service::create([
        'title' => $serviceData['title'],
        'slug' => $serviceData['slug'],
        'description' => $serviceData['description'],
        'icon' => $serviceData['icon'],
        'image' => $imagePath,
        'category' => $serviceData['category'],
        'is_featured' => $index < 4 ? true : false, // First 4 are featured
        'order' => $index + 1
    ]);

    echo "✓ Created service: {$serviceData['title']}\n";
}

echo "\n✅ All services created successfully!\n";
echo "Total services in database: " . Service::count() . "\n";
