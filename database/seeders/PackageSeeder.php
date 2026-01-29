<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Package;

class PackageSeeder extends Seeder
{
    public function run()
    {
        // Clear existing packages
        Package::truncate();

        // Create Starter Package
        Package::create([
            'name' => 'Starter',
            'slug' => 'starter',
            'price' => 50000,
            'currency' => 'PKR',
            'description' => 'Perfect for small gatherings',
            'features' => [
                'Up to 50 guests',
                'Venue coordination',
                'Basic decoration',
                'Catering arrangement',
                'Event timeline',
                'On-site coordination'
            ],
            'is_popular' => false,
            'is_active' => true,
            'order' => 1
        ]);

        // Create Professional Package (Most Popular)
        Package::create([
            'name' => 'Professional',
            'slug' => 'professional',
            'price' => 150000,
            'currency' => 'PKR',
            'description' => 'Ideal for medium-sized events',
            'features' => [
                'Up to 200 guests',
                'Premium venue selection',
                'Custom decoration',
                'Full catering service',
                'Detailed planning',
                'Full-day coordination',
                'Photography (4 hours)',
                'Entertainment options'
            ],
            'is_popular' => true,
            'is_active' => true,
            'order' => 2
        ]);

        // Create Premium Package
        Package::create([
            'name' => 'Premium',
            'slug' => 'premium',
            'price' => 300000,
            'currency' => 'PKR',
            'description' => 'Ultimate luxury experience',
            'features' => [
                'Unlimited guests',
                'Luxury venue options',
                'Premium decoration',
                'Gourmet catering',
                'Complete event design',
                'Multi-day coordination',
                'Full photography & video',
                'Premium entertainment'
            ],
            'is_popular' => false,
            'is_active' => true,
            'order' => 3
        ]);
    }
}
